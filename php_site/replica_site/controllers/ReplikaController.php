<?php
/** Endpoint antar-server (bertanda tangan HMAC). Tidak untuk pengunjung. */
class ReplikaController extends Controller {

    public array $actions = ['health', 'manifest', 'ddl', 'rows', 'files', 'file', 'push', 'push_file', 'status', 'command', 'logs', 'clear_logs', 'tick'];
    private array $in = [];

    private function guard(string $action, string $needRole = ''): void {
        header('X-Robots-Tag: noindex');
        header('Cache-Control: no-store');
        $raw = (string) file_get_contents('php://input');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Replica::verify($action, $raw)) { http_response_code(403); $this->json(['ok' => false, 'error' => 'Tanda tangan tidak valid.']); }
        if ($needRole !== '' && Replica::role() !== $needRole) { http_response_code(409); $this->json(['ok' => false, 'error' => 'Peran server tidak sesuai (' . Replica::role() . ').']); }
        if (!empty($_SERVER['HTTP_X_RP_GZIP'])) $raw = (string) @gzdecode($raw);
        $this->in = (array) (json_decode($raw, true) ?: []);
        session_write_close();
        @set_time_limit(300);
    }

    public function index(): void { $this->notFound(); }

    public function health(): void {
        $this->guard('health');
        $db = true;
        try { db_val('SELECT 1'); } catch (Throwable $e) { $db = false; }
        $this->json(['ok' => true, 'db' => $db, 'role' => Replica::role(), 'time' => time(), 'metrics' => Replica::metrics()]);
    }

    public function manifest(): void {
        $this->guard('manifest', 'primary');
        $this->json(['ok' => true, 'tables' => ReplicaSync::manifest()]);
    }

    public function ddl(): void {
        $this->guard('ddl', 'primary');
        $this->json(['ok' => true, 'ddl' => ReplicaSync::ddl((string) ($this->in['table'] ?? ''))]);
    }

    public function rows(): void {
        $this->guard('rows', 'primary');
        $t = (string) ($this->in['table'] ?? '');
        if (!in_array($t, ReplicaSync::tables(), true)) $this->json(['ok' => false, 'error' => 'Tabel tidak dikenal']);
        $this->json(['ok' => true, 'rows' => ReplicaSync::rows($t, $this->in)]);
    }

    public function files(): void {
        $this->guard('files', 'primary');
        $this->json(['ok' => true, 'files' => ReplicaSync::fileManifest()]);
    }

    public function file(): void {
        $this->guard('file', 'primary');
        $p = ReplicaSync::safePath((string) ($this->in['path'] ?? ''));
        if (!$p || !is_file($p)) { http_response_code(404); exit; }
        while (ob_get_level()) ob_end_clean();
        header('Content-Type: application/octet-stream');
        header('Content-Length: ' . filesize($p));
        readfile($p);
        exit;
    }

    public function push(): void {
        $this->guard('push', 'primary');
        $r = ReplicaSync::acceptPush((string) ($this->in['table'] ?? ''), (string) ($this->in['since'] ?? ''), (array) ($this->in['rows'] ?? []));
        $this->json($r);
    }

    public function push_file(): void {
        $this->guard('push_file', 'primary');
        $rel = (string) ($this->in['path'] ?? '');
        $p = ReplicaSync::safePath($rel);
        if (!$p || !(str_starts_with($rel, 'uploads/') || str_starts_with($rel, 'storage/letters/')) || preg_match('/\.(php\d?|phtml|phar|htaccess|cgi|pl|sh)$/i', $rel)) $this->json(['ok' => false, 'error' => 'Path ditolak']);
        $data = base64_decode((string) ($this->in['data'] ?? ''), true);
        if ($data === false) $this->json(['ok' => false, 'error' => 'Data rusak']);
        if (is_file($p) && filemtime($p) > (int) ($this->in['mtime'] ?? 0)) $this->json(['ok' => true, 'skipped' => 'file utama lebih baru']);
        if (!is_dir(dirname($p))) @mkdir(dirname($p), 0755, true);
        $ok = @file_put_contents($p, $data) !== false;
        if ($ok) @touch($p, (int) ($this->in['mtime'] ?? time()));
        $this->json(['ok' => $ok]);
    }

    public function status(): void {
        $this->guard('status', 'replica');
        $this->json(['ok' => true, 'status' => Replica::localStatus()]);
    }

    public function command(): void {
        $this->guard('command', 'replica');
        $this->json(ReplicaOps::command((string) ($this->in['action'] ?? ''), $this->in));
    }

    public function logs(): void {
        $this->guard('logs');
        $this->json(['ok' => true, 'logs' => Replica::logs((string) ($this->in['q'] ?? ''), (string) ($this->in['level'] ?? ''), (int) ($this->in['limit'] ?? 80))]);
    }

    public function clear_logs(): void {
        $this->guard('clear_logs');
        $this->json(['ok' => true, 'cleared' => Replica::clearLogs()]);
    }

    /** Pemicu cron lewat HTTP untuk VPS 1Panel (PHP di dalam container): /replika/tick?k=KUNCI */
    public function tick(): void {
        header('Cache-Control: no-store');
        if (!Replica::isReplica() || !hash_equals(hash_hmac('sha256', 'tick', Replica::secret()), (string) ($_GET['k'] ?? ''))) { http_response_code(403); $this->json(['ok' => false]); }
        session_write_close();
        @ignore_user_abort(true);
        @set_time_limit(280);
        $this->json(ReplicaOps::tick(!empty($_GET['sync'])));
    }
}
