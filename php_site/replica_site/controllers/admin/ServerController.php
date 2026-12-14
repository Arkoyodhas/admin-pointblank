<?php
/** Panel Server Cadangan (Super Admin): status dua markas, sinkron, failover, log error. */
class ServerController extends Controller {

    public array $actions = ['index', 'data', 'setup', 'settings', 'command', 'logs', 'clear_logs'];

    public function __construct() {
        Auth::requireSuperAdmin();
        Replica::ensureSchema();
        CommandCenter::ensureSchema();
    }

    public function index(): void {
        $this->adminView('server', ['pageTitle' => 'Server Cadangan', 'node' => Replica::node(), 'rs' => Replica::settings(), 'snapshot' => self::panel()]);
    }

    public static function panel(): array {
        $local = Replica::localStatus();
        $rep = null; $peerErr = '';
        if (Replica::role() === 'primary' && Replica::configured()) {
            $r = Replica::callPeer('status', [], 12);
            if (!empty($r['ok'])) $rep = $r['status']; else $peerErr = (string) ($r['error'] ?? 'VPS tidak merespons');
        } elseif (Replica::isReplica()) {
            $rep = $local;
        }
        $n = Replica::node();
        $expiry = Cache::get('rp-expiry-report');
        if (!is_array($expiry)) { $expiry = Replica::expiryReport(); Cache::put('rp-expiry-report', $expiry, 21600); }
        $mode = $rep['mode'] ?? 'normal';
        return [
            'role' => Replica::role(), 'configured' => Replica::configured(),
            'node' => ['vps_url' => $n['vps_url'] ?? '', 'primary_url' => $n['primary_url'] ?? (setting('cc_site_url') ?: url('')), 'primary_ip' => $rep['primary_ip'] ?? ($n['primary_ip'] ?? ''), 'vps_ip' => $rep['vps_ip'] ?? ($n['vps_ip'] ?? '')],
            'local' => $local, 'replica' => $rep, 'peer_error' => $peerErr,
            'serving' => $mode === 'failover' ? 'vps' : 'primary',
            'lag' => $rep && !empty($rep['last_sync']) ? time() - (int) $rep['last_sync'] : null,
            'settings' => Replica::settings(), 'expiry' => $expiry, 'now' => time(),
            'local_events' => Replica::role() === 'primary' ? Replica::events(40) : [],
        ];
    }

    private function postJson(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !csrf_valid()) { http_response_code(419); $this->json(['ok' => false, 'error' => 'Sesi kedaluwarsa. Muat ulang halaman.']); }
        session_write_close();
        @set_time_limit(600);
    }

    public function data(): void {
        session_write_close();
        $this->json(['ok' => true, 'data' => self::panel()]);
    }

    /** Langkah awal di server utama: alamat VPS + kunci rahasia bersama. */
    public function setup(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/server');
        verify_csrf();
        if (Replica::isReplica()) {
            $ips = array_filter(['primary_ip' => trim((string) ($_POST['primary_ip'] ?? '')), 'vps_ip' => trim((string) ($_POST['vps_ip'] ?? ''))], fn($v) => filter_var($v, FILTER_VALIDATE_IP));
            if ($ips) Replica::saveNode($ips);
            flash('success', 'Alamat IP server disimpan.');
            redirect('admin/server');
        }
        $vps = rtrim(trim((string) ($_POST['vps_url'] ?? '')), '/');
        if (!preg_match('#^https?://[a-z0-9.-]+(:\d+)?$#i', $vps)) { flash('danger', 'Alamat VPS harus seperti https://cadangan.domain.id (tanpa garis miring di akhir).'); redirect('admin/server'); }
        $data = ['role' => 'primary', 'vps_url' => $vps];
        $newSecret = !Replica::configured() || !empty($_POST['regen']);
        if ($newSecret) $data['secret'] = bin2hex(random_bytes(32));
        Replica::saveNode($data);
        $ips = array_filter(['primary_ip' => trim((string) ($_POST['primary_ip'] ?? '')), 'vps_ip' => trim((string) ($_POST['vps_ip'] ?? ''))], fn($v) => filter_var($v, FILTER_VALIDATE_IP));
        if ($ips && !$newSecret) Replica::callPeer('command', ['action' => 'set_node'] + $ips, 15);
        if ($ips) Replica::saveNode(['peer_ips' => $ips]);
        log_activity('edit', 'server', 'Konfigurasi server cadangan diperbarui' . ($newSecret ? ' (kunci baru dibuat)' : ''));
        if ($newSecret) $_SESSION['rp_show_secret'] = Replica::secret();
        flash('success', $newSecret ? 'Kunci rahasia baru dibuat. Salin kunci di bawah ke skrip pemasang VPS.' : 'Konfigurasi disimpan.');
        redirect('admin/server');
    }

    public function settings(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/server');
        verify_csrf();
        $pin = trim((string) ($_POST['rp_pin'] ?? ''));
        if ($pin !== '' && !preg_match('/^\d{4,8}$/', $pin)) { flash('danger', 'PIN WhatsApp harus 4–8 angka. Tidak ada yang disimpan.'); redirect('admin/server'); }
        $tok = trim((string) ($_POST['rp_cf_token'] ?? ''));
        if ($tok !== '' && !Replica::configured()) { flash('danger', 'Simpan alamat VPS dulu (kunci rahasia diperlukan untuk mengenkripsi token).'); redirect('admin/server'); }
        $int = fn(string $k, int $min, int $max, int $def) => (string) max($min, min($max, (int) ($_POST[$k] ?? $def)));
        set_setting('rp_interval_min', $int('rp_interval_min', 1, 60, 5));
        set_setting('rp_fail_threshold', $int('rp_fail_threshold', 2, 10, 3));
        set_setting('rp_stable_min', $int('rp_stable_min', 3, 120, 10));
        set_setting('rp_auto_failover', isset($_POST['rp_auto_failover']) ? '1' : '0');
        set_setting('rp_auto_failback', isset($_POST['rp_auto_failback']) ? '1' : '0');
        $recs = implode(',', array_filter(array_map(fn($r) => strtolower(trim($r)), explode(',', (string) ($_POST['rp_cf_records'] ?? ''))), fn($r) => preg_match('/^[a-z0-9.-]+$/', $r)));
        set_setting('rp_cf_records', $recs);
        foreach (['rp_domain_expiry', 'rp_vps_domain_expiry'] as $k) { $v = (string) ($_POST[$k] ?? ''); set_setting($k, preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? $v : ''); }
        if ($tok !== '') set_setting('rp_cf_token_enc', Replica::encrypt($tok));
        if ($pin !== '') set_setting('rp_pin_hash', password_hash($pin, PASSWORD_DEFAULT));
        Cache::forget('rp-expiry-report');
        log_activity('edit', 'server', 'Pengaturan server cadangan diperbarui');
        if (Replica::role() === 'primary' && Replica::configured()) Replica::callPeer('command', ['action' => 'sync_now'], 5);
        flash('success', 'Pengaturan disimpan. VPS memakai pengaturan baru setelah sinkron berikutnya.');
        redirect('admin/server');
    }

    public function command(): void {
        $this->postJson();
        $action = (string) ($_POST['action'] ?? '');
        if (!in_array($action, ['sync_now', 'failover', 'failback', 'test', 'cf_check'], true)) $this->json(['ok' => false, 'error' => 'Perintah tidak dikenal.']);
        if ($action === 'cf_check') {
            $r = Replica::cfRecords();
            $this->json($r['ok'] ? ['ok' => true, 'message' => 'Cloudflare OK: ' . implode(', ', array_map(fn($x) => $x['name'] . ' → ' . $x['content'], $r['records'])), 'records' => $r['records']] : ['ok' => false, 'error' => $r['error']]);
        }
        log_activity('server', 'server', 'Perintah server cadangan: ' . $action);
        $r = Replica::isReplica() ? ReplicaOps::command($action) : Replica::callPeer('command', ['action' => $action], 590);
        $this->json($r + ['data' => self::panel()]);
    }

    public function logs(): void {
        session_write_close();
        $q = mb_substr((string) ($_GET['q'] ?? ''), 0, 100);
        $lvl = in_array($_GET['level'] ?? '', ['error', 'warning', 'notice', 'info'], true) ? (string) $_GET['level'] : '';
        if (($_GET['node'] ?? 'local') === 'peer') {
            $r = Replica::callPeer('logs', ['q' => $q, 'level' => $lvl, 'limit' => 120], 20);
            $this->json(!empty($r['ok']) ? ['ok' => true, 'logs' => $r['logs']] : ['ok' => false, 'error' => $r['error'] ?? 'Server pasangan tidak merespons']);
        }
        $this->json(['ok' => true, 'logs' => Replica::logs($q, $lvl, 120), 'files' => array_map('basename', Replica::logFiles())]);
    }

    public function clear_logs(): void {
        $this->postJson();
        $peer = ($_POST['node'] ?? 'local') === 'peer';
        $r = $peer ? Replica::callPeer('clear_logs', [], 15) : ['ok' => true, 'cleared' => Replica::clearLogs()];
        log_activity('delete', 'server', 'Bersihkan log error ' . ($peer ? 'server pasangan' : 'server ini'));
        $this->json(!empty($r['ok']) ? ['ok' => true, 'message' => (int) $r['cleared'] . ' file log dibersihkan.'] : ['ok' => false, 'error' => $r['error'] ?? 'Gagal']);
    }
}
