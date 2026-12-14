<?php

/** Dynamic Island: panel ringkas di kiri bawah (gaya Apple/Nusa) yang isinya diatur admin. */
class IslandController extends Controller {

    public array $actions = ['index', 'simpan'];

    public const TABS = [
        'general' => ['bi-grid-1x2-fill', 'Ringkasan', 'Semua fitur dalam satu layar'],
        'notifications' => ['bi-bell-fill', 'Kabar Desa', 'Pengumuman, aplikasi & masukan'],
        'pages' => ['bi-journal-bookmark-fill', 'Tersimpan', 'Sambutan, perangkat & halaman'],
        'todo' => ['bi-check2-square', 'Tugas', 'Catatan tugas pribadi'],
        'pomodoro' => ['bi-stopwatch-fill', 'Fokus', 'Timer belajar & kerja'],
        'prayer' => ['bi-moon-stars-fill', 'Sholat', 'Jadwal sholat hari ini'],
        'settings' => ['bi-gear-fill', 'Pengaturan', 'Tampilan & pemberitahuan'],
    ];

    /** Menu lama (versi sebelumnya) yang kini digabung ke Pengaturan. */
    private const LEGACY = ['display' => 'settings', 'appearance' => 'settings', 'hud' => 'settings'];

    public function __construct() { Auth::requirePermission('kelola_tampilan'); }

    public static function enabled(): bool { return setting('di_enabled', '1') === '1'; }

    public static function stashOn(): bool { return self::enabled() && setting('di_stash_enabled', '1') === '1'; }

    /** Urutan menu yang diatur admin; menu baru/terlewat ditambahkan di akhir. */
    public static function order(): array {
        $saved = array_map(fn($k) => self::LEGACY[$k] ?? $k, array_filter(array_map('trim', explode(',', setting('di_order', '')))));
        $keys = array_values(array_unique(array_intersect($saved, array_keys(self::TABS))));
        return array_merge($keys, array_values(array_diff(array_keys(self::TABS), $keys)));
    }

    public static function config(): array {
        $on = array_map(fn($k) => self::LEGACY[$k] ?? $k, array_filter(array_map('trim', explode(',', setting('di_tabs', implode(',', array_keys(self::TABS)))))));
        if (!in_array('settings', $on, true)) $on[] = 'settings';
        $tabs = [];
        foreach (self::order() as $k) {
            [$ic, $lb, $sub] = self::TABS[$k];
            if (in_array($k, $on, true)) $tabs[] = ['key' => $k, 'icon' => $ic, 'label' => self::label($k), 'sub' => $sub];
        }
        $lat = setting('di_prayer_lat', '') ?: setting('map_lat', '');
        $lng = setting('di_prayer_lng', '') ?: setting('map_lng', '');
        $notif = feature_enabled('push_pwa') && setting('webnotif_enabled', '1') === '1';
        $keys = array_column($tabs, 'key');
        $def = setting('di_default_tab', 'general');
        return [
            'tabs' => $tabs,
            'defaultTab' => in_array($def, $keys, true) ? $def : ($keys[0] ?? 'general'),
            'greeting' => setting('di_greeting', ''),
            'accent' => setting_color('di_accent', '#0a84ff'),
            'theme' => in_array(setting('di_theme', 'dark'), ['dark', 'light', 'auto'], true) ? setting('di_theme', 'dark') : 'dark',
            'pill' => in_array(setting('di_pill', 'auto'), ['auto', 'time', 'prayer', 'date'], true) ? setting('di_pill', 'auto') : 'auto',
            'stash' => self::stashOn(),
            'stashDelay' => max(2, min(30, (int) setting('di_stash_delay', '4'))),
            'absorbFeedback' => setting('di_absorb_feedback', '1') === '1',
            'feedback' => feedback_available(),
            'notifUrl' => $notif ? url('api/notifications') : '',
            'appUrl' => feature_enabled('push_pwa') ? url('aplikasi') : '',
            'homeUrl' => url(''),
            'push' => feature_enabled('push_pwa') && WebPush::publicKey() !== '',
            'mascot' => setting('di_mascot', '1') === '1',
            'afk' => max(10, min(300, (int) setting('di_afk_seconds', '30'))),
            'appName' => setting('pwa_name', '') ?: setting('village_name'),
            'villageName' => setting('village_name', 'Desa'),
            'prayer' => [
                'lat' => is_numeric($lat) ? (float) $lat : null,
                'lng' => is_numeric($lng) ? (float) $lng : null,
                'tz' => (new DateTime('now'))->getOffset() / 3600,
                'fajr' => (float) (setting('di_prayer_fajr', '20') ?: 20),
                'isha' => (float) (setting('di_prayer_isha', '18') ?: 18),
                'ihtiyat' => max(0, min(5, (int) setting('di_prayer_ihtiyat', '2'))),
                'remind' => max(0, min(30, (int) setting('di_prayer_remind', '10'))),
                'place' => setting('di_prayer_place', '') ?: setting('village_name'),
            ],
            'pomo' => ['work' => max(5, min(90, (int) setting('di_pomo_work', '25'))), 'brk' => max(1, min(30, (int) setting('di_pomo_break', '5')))],
            'hud' => [
                'announce' => setting('di_hud_announce', '1') === '1',
                'prayer' => setting('di_hud_prayer', '1') === '1',
                'pomodoro' => setting('di_hud_pomodoro', '1') === '1',
                'welcome' => setting('di_hud_welcome', '1') === '1',
            ],
        ];
    }

    public function index(): void {
        $this->adminView('dynamic_island', ['pageTitle' => 'Dynamic Island']);
    }

    /** Nama menu: nama dari admin, atau nama bawaan Indonesia (nama Inggris versi lama diabaikan). */
    public static function label(string $k): string {
        $v = setting('di_label_' . $k, '');
        $old = ['General', 'Notifications', 'Pages', 'To-do', 'Pomodoro', 'Prayer', 'Display', 'Appearance', 'HUD & popups', 'Widgets'];
        return ($v !== '' && !in_array($v, $old, true)) ? $v : self::TABS[$k][1];
    }

    public function simpan(): void {
        verify_csrf();
        $bool = fn(string $k) => isset($_POST[$k]) ? '1' : '0';
        $pick = fn(string $k, array $ok, string $def) => in_array((string) ($_POST[$k] ?? ''), $ok, true) ? (string) $_POST[$k] : $def;
        $num = fn(string $k, float $min, float $max, string $def) => is_numeric($_POST[$k] ?? null) ? (string) max($min, min($max, (float) $_POST[$k])) : $def;
        foreach (['di_enabled', 'di_stash_enabled', 'di_absorb_feedback', 'di_hud_announce', 'di_hud_prayer', 'di_hud_pomodoro', 'di_hud_welcome', 'di_mascot'] as $k) set_setting($k, $bool($k));
        $order = array_values(array_unique(array_intersect((array) ($_POST['di_order'] ?? []), array_keys(self::TABS))));
        $order = array_merge($order, array_values(array_diff(array_keys(self::TABS), $order)));
        set_setting('di_order', implode(',', $order));
        $tabs = array_values(array_intersect($order, array_merge((array) ($_POST['di_tabs'] ?? []), ['settings'])));
        set_setting('di_tabs', implode(',', $tabs));
        set_setting('di_afk_seconds', $num('di_afk_seconds', 10, 300, '30'));
        foreach (array_keys(self::TABS) as $k) set_setting('di_label_' . $k, mb_substr(trim((string) ($_POST['di_label_' . $k] ?? '')), 0, 24));
        set_setting('di_default_tab', $pick('di_default_tab', array_keys(self::TABS), 'general'));
        set_setting('di_theme', $pick('di_theme', ['dark', 'light', 'auto'], 'dark'));
        set_setting('di_pill', $pick('di_pill', ['auto', 'time', 'prayer', 'date'], 'auto'));
        set_setting('di_scope', $pick('di_scope', ['all', 'home'], 'all'));
        $accent = trim((string) ($_POST['di_accent'] ?? ''));
        set_setting('di_accent', preg_match('/^#[0-9a-f]{6}$/i', $accent) ? strtolower($accent) : '#0a84ff');
        set_setting('di_greeting', mb_substr(trim((string) ($_POST['di_greeting'] ?? '')), 0, 160));
        set_setting('di_stash_delay', $num('di_stash_delay', 2, 30, '4'));
        foreach (['di_prayer_lat' => [-90, 90], 'di_prayer_lng' => [-180, 180]] as $k => [$a, $b]) {
            $v = trim((string) ($_POST[$k] ?? ''));
            set_setting($k, is_numeric($v) ? (string) max($a, min($b, (float) $v)) : '');
        }
        set_setting('di_prayer_place', mb_substr(trim((string) ($_POST['di_prayer_place'] ?? '')), 0, 60));
        set_setting('di_prayer_fajr', $num('di_prayer_fajr', 15, 21, '20'));
        set_setting('di_prayer_isha', $num('di_prayer_isha', 15, 21, '18'));
        set_setting('di_prayer_ihtiyat', $num('di_prayer_ihtiyat', 0, 5, '2'));
        set_setting('di_prayer_remind', $num('di_prayer_remind', 0, 30, '10'));
        set_setting('di_pomo_work', $num('di_pomo_work', 5, 90, '25'));
        set_setting('di_pomo_break', $num('di_pomo_break', 1, 30, '5'));
        if (function_exists('invalidate_public_cache')) invalidate_public_cache();
        log_activity('edit', 'dynamic-island', 'Mengubah pengaturan Dynamic Island');
        flash('success', 'Pengaturan Dynamic Island disimpan.');
        redirect('admin/dynamic-island');
    }
}
