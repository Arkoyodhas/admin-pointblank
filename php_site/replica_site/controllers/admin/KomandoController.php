<?php
/** Pusat Komando Superadmin (gaya HUD game): monitor, ancaman, cuaca, misi harian, notifikasi WA. */
class KomandoController extends Controller {

    public array $actions = ['index', 'data', 'scan', 'settings', 'test_wa', 'summary_now', 'monitor_add', 'monitor_delete', 'monitor_toggle', 'block_ip', 'unblock_ip'];

    public function __construct() {
        Auth::requireSuperAdmin();
        CommandCenter::ensureSchema();
    }

    public function index(): void {
        if (setting('cc_site_url') === '') set_setting('cc_site_url', url(''));
        $this->adminView('komando', [
            'pageTitle' => 'Pusat Komando',
            'cc' => CommandCenter::settings(),
            'snapshot' => CommandCenter::snapshot(),
            'siteUrl' => setting('cc_site_url'),
        ]);
    }

    /** Data live untuk polling; menjalankan siklus pemantauan bila cron belum berjalan. */
    public function data(): void {
        session_write_close();
        try { CommandCenter::runCycle(false); } catch (Throwable $e) { error_log('CC cycle: ' . $e->getMessage()); }
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }

    private function postJson(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) {
            http_response_code(419);
            $this->json(['ok' => false, 'error' => 'Sesi kedaluwarsa. Muat ulang halaman.']);
        }
    }

    public function scan(): void {
        $this->postJson();
        session_write_close();
        $r = CommandCenter::runCycle(true);
        $this->json(['ok' => true, 'result' => $r, 'data' => CommandCenter::snapshot()]);
    }

    public function settings(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/komando');
        verify_csrf();
        $nums = []; $rejected = [];
        foreach (preg_split('/[,;\r\n]+/', (string) ($_POST['cc_wa_targets'] ?? '')) ?: [] as $raw) {
            $raw = trim($raw);
            if ($raw === '') continue;
            $n = Fonnte::normalize($raw);
            if (strlen($n) >= 9 && strlen($n) <= 15) $nums[] = $n; else $rejected[] = mb_substr($raw, 0, 30);
        }
        $time = (string) ($_POST['cc_summary_time'] ?? '06:30');
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $time)) $time = '06:30';
        $city = mb_substr(trim(strip_tags((string) ($_POST['cc_city'] ?? ''))), 0, 80);
        $site = trim((string) ($_POST['cc_site_url'] ?? ''));
        if ($site !== '' && !preg_match('#^https?://#i', $site)) $site = '';
        set_setting('cc_wa_targets', implode(',', array_slice(array_unique($nums), 0, 5)));
        set_setting('cc_summary_time', $time);
        set_setting('cc_city', $city);
        set_setting('cc_site_url', $site !== '' ? rtrim($site, '/') . '/' : url(''));
        foreach (['cc_summary_enabled', 'cc_alert_down', 'cc_alert_attack'] as $k) set_setting($k, isset($_POST[$k]) ? '1' : '0');
        set_setting('cc_cooldown_min', (string) max(5, min(1440, (int) ($_POST['cc_cooldown_min'] ?? 30))));
        set_setting('cc_flood_threshold', (string) max(30, min(5000, (int) ($_POST['cc_flood_threshold'] ?? 150))));
        log_activity('edit', 'komando', 'Pengaturan Pusat Komando diperbarui');
        flash($rejected ? 'warning' : 'success', 'Pengaturan Pusat Komando disimpan.' . ($rejected ? ' Nomor tidak valid diabaikan: ' . e(implode(', ', $rejected)) : ''));
        redirect('admin/komando#pengaturan');
    }

    public function test_wa(): void {
        $this->postJson();
        $r = CommandCenter::sendWa("🎮 *TES PUSAT KOMANDO*\nNotifikasi WhatsApp " . setting('village_name') . " berhasil terhubung.\nPeringatan server & ringkasan harian akan dikirim ke nomor ini.\n\n" . date('d/m/Y H:i') . ' WIB');
        $this->json(['ok' => $r['ok'], 'message' => $r['ok'] ? 'Pesan tes terkirim ke ' . $r['sent'] . ' nomor.' : 'Gagal: ' . $r['error']]);
    }

    public function summary_now(): void {
        $this->postJson();
        $r = CommandCenter::sendWa(CommandCenter::summaryText());
        if ($r['ok']) { set_setting('cc_last_summary_date', date('Y-m-d')); set_setting('cc_last_summary_status', 'ok'); }
        $this->json(['ok' => $r['ok'], 'message' => $r['ok'] ? 'Ringkasan harian terkirim ke ' . $r['sent'] . ' nomor.' : 'Gagal: ' . $r['error']]);
    }

    public function monitor_add(): void {
        $this->postJson();
        $name = mb_substr(trim(strip_tags((string) ($_POST['name'] ?? ''))), 0, 80);
        $url = trim((string) ($_POST['url'] ?? ''));
        if ($name === '' || !filter_var($url, FILTER_VALIDATE_URL) || !preg_match('#^https?://#i', $url) || strlen($url) > 255) {
            $this->json(['ok' => false, 'error' => 'Isi nama dan alamat lengkap diawali http:// atau https://']);
        }
        if (!CommandCenter::publicHost((string) parse_url($url, PHP_URL_HOST))) {
            $this->json(['ok' => false, 'error' => 'Alamat jaringan internal/privat tidak boleh dipantau.']);
        }
        if ((int) db_val("SELECT COUNT(*) FROM cc_monitors") >= 30) $this->json(['ok' => false, 'error' => 'Maksimal 30 target.']);
        $id = db_insert('cc_monitors', ['name' => $name, 'url' => $url, 'created_at' => date('Y-m-d H:i:s')]);
        $r = CommandCenter::httpCheck($url);
        db_update('cc_monitors', ['last_status' => $r['status'], 'last_code' => $r['code'], 'last_ms' => $r['ms'], 'last_error' => $r['error'] ?: null, 'last_checked_at' => date('Y-m-d H:i:s'), 'last_change_at' => date('Y-m-d H:i:s')], 'id = ?', [$id]);
        db_insert('cc_checks', ['monitor_id' => $id, 'status' => $r['status'], 'code' => $r['code'], 'ms' => $r['ms'], 'checked_at' => date('Y-m-d H:i:s')]);
        log_activity('create', 'komando', 'Tambah target monitor: ' . $name . ' (' . $url . ')');
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }

    public function monitor_delete(): void {
        $this->postJson();
        $id = (int) ($_POST['id'] ?? 0);
        db_exec("DELETE FROM cc_monitors WHERE id = ?", [$id]);
        db_exec("DELETE FROM cc_checks WHERE monitor_id = ?", [$id]);
        log_activity('delete', 'komando', 'Hapus target monitor #' . $id);
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }

    public function monitor_toggle(): void {
        $this->postJson();
        db_exec("UPDATE cc_monitors SET is_active = 1 - is_active WHERE id = ?", [(int) ($_POST['id'] ?? 0)]);
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }

    public function block_ip(): void {
        $this->postJson();
        $ip = trim((string) ($_POST['ip'] ?? ''));
        if (!filter_var($ip, FILTER_VALIDATE_IP)) $this->json(['ok' => false, 'error' => 'IP tidak valid.']);
        if ($ip === Visitor::ip()) $this->json(['ok' => false, 'error' => 'Tidak bisa memblokir IP Anda sendiri.']);
        $reason = mb_substr(trim(strip_tags((string) ($_POST['reason'] ?? 'Pusat Komando'))), 0, 200);
        db_exec("INSERT IGNORE INTO blocked_ips (ip, reason, created_by, created_at) VALUES (?, ?, ?, NOW())", [$ip, 'Pusat Komando: ' . $reason, (int) Auth::user()['id']]);
        log_activity('block_ip', 'komando', 'Blokir IP ' . $ip . ' (' . $reason . ')');
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }

    public function unblock_ip(): void {
        $this->postJson();
        $ip = trim((string) ($_POST['ip'] ?? ''));
        db_exec("DELETE FROM blocked_ips WHERE ip = ?", [$ip]);
        log_activity('unblock_ip', 'komando', 'Buka blokir IP ' . $ip);
        $this->json(['ok' => true, 'data' => CommandCenter::snapshot()]);
    }
}
