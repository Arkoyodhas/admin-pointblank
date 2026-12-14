<?php
/** Server cadangan (shared hosting ⇄ VPS): konfigurasi node, tanda tangan, status, Cloudflare, log, SSL/domain. */
class Replica {
    const NOISY = ['visit_logs', 'request_rate_limits', 'cc_checks', 'cc_security_events', 'wa_autoreplies'];

    /* ---------- Node (file lokal, TIDAK ikut sinkron) ---------- */
    public static function dir(): string {
        $d = BASE_PATH . '/storage/replika';
        if (!is_dir($d)) @mkdir($d, 0700, true);
        if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\nDeny from all\n");
        return $d;
    }

    private static ?array $node = null;

    public static function node(): array {
        if (self::$node === null) {
            $f = self::dir() . '/node.php';
            self::$node = is_file($f) ? (array) (include $f) : [];
        }
        return self::$node;
    }

    public static function saveNode(array $data): void {
        $data = array_merge(self::node(), $data);
        $f = self::dir() . '/node.php';
        file_put_contents($f, "<?php\nreturn " . var_export($data, true) . ";\n", LOCK_EX);
        @chmod($f, 0600);
        if (function_exists('opcache_invalidate')) @opcache_invalidate($f, true);
        self::$node = $data;
    }

    public static function role(): string { return (string) (self::node()['role'] ?? 'none'); }
    public static function isReplica(): bool { return self::role() === 'replica'; }
    public static function secret(): string { return (string) (self::node()['secret'] ?? ''); }
    public static function configured(): bool { return strlen(self::secret()) >= 32 && self::role() !== 'none'; }

    /* ---------- Tanda tangan HMAC ---------- */
    public static function signature(string $ts, string $nonce, string $action, string $body): string {
        return hash_hmac('sha256', $ts . "\n" . $nonce . "\n" . $action . "\n" . hash('sha256', $body), self::secret());
    }

    public static function verify(string $action, string $body): bool {
        if (!self::configured()) return false;
        $ts = (string) ($_SERVER['HTTP_X_RP_TIME'] ?? '');
        $nonce = (string) ($_SERVER['HTTP_X_RP_NONCE'] ?? '');
        $sig = (string) ($_SERVER['HTTP_X_RP_SIG'] ?? '');
        if (!ctype_digit($ts) || abs(time() - (int) $ts) > 300 || !preg_match('/^[a-f0-9]{32}$/', $nonce)) return false;
        if (!hash_equals(self::signature($ts, $nonce, $action, $body), $sig)) return false;
        $nk = 'rp-nonce-' . $nonce;
        if (Cache::get($nk) !== null) return false;
        Cache::put($nk, 1, 900);
        return true;
    }

    /** Panggil node lain. $raw=true mengembalikan isi mentah (unduh file). */
    public static function call(string $base, string $action, array $payload = [], ?string $resolveIp = null, int $timeout = 60, bool $raw = false, ?string $rawBody = null) {
        if ($base === '' || !self::configured()) return ['ok' => false, 'error' => 'Server cadangan belum dikonfigurasi.'];
        $body = $rawBody ?? json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
        $gz = $rawBody === null && strlen($body) > 2048;
        $send = $gz ? gzencode($body, 6) : $body;
        $ts = (string) time(); $nonce = bin2hex(random_bytes(16));
        $url = rtrim($base, '/') . '/replika/' . str_replace('_', '-', $action);
        $ch = curl_init($url);
        $headers = ['Content-Type: application/octet-stream', 'X-RP-Time: ' . $ts, 'X-RP-Nonce: ' . $nonce, 'X-RP-Sig: ' . self::signature($ts, $nonce, $action, $send), 'Accept-Encoding: gzip'];
        if ($gz) $headers[] = 'X-RP-Gzip: 1';
        $opt = [CURLOPT_POST => true, CURLOPT_POSTFIELDS => $send, CURLOPT_HTTPHEADER => $headers, CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 10, CURLOPT_TIMEOUT => $timeout, CURLOPT_ENCODING => '', CURLOPT_USERAGENT => 'DesaReplika/1.0',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS];
        if ($resolveIp) {
            $p = parse_url($url);
            $port = (int) ($p['port'] ?? (($p['scheme'] ?? 'https') === 'https' ? 443 : 80));
            $opt[CURLOPT_RESOLVE] = [$p['host'] . ':' . $port . ':' . $resolveIp];
        }
        curl_setopt_array($ch, $opt);
        $t = microtime(true);
        $res = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_errno($ch) ? curl_error($ch) : '';
        curl_close($ch);
        $ms = (int) round((microtime(true) - $t) * 1000);
        if ($err !== '' || $res === false) return ['ok' => false, 'error' => 'Koneksi gagal: ' . $err, 'ms' => $ms, 'code' => $code];
        if ($raw) return $code === 200 ? ['ok' => true, 'body' => $res, 'ms' => $ms] : ['ok' => false, 'error' => 'HTTP ' . $code, 'code' => $code, 'ms' => $ms];
        $d = json_decode((string) $res, true);
        if (!is_array($d)) return ['ok' => false, 'error' => 'Respons tidak valid (HTTP ' . $code . ')', 'code' => $code, 'ms' => $ms];
        $d['ms'] = $ms; $d['code'] = $code;
        return $d;
    }

    /** Alamat node pasangan + IP paksa (replika memanggil utama langsung ke IP hosting, melewati Cloudflare). */
    public static function peer(): array {
        $n = self::node();
        return self::isReplica() ? [(string) ($n['primary_url'] ?? ''), ($n['primary_ip'] ?? '') ?: null] : [(string) ($n['vps_url'] ?? ''), null];
    }

    public static function callPeer(string $action, array $payload = [], int $timeout = 30) {
        [$url, $ip] = self::peer();
        return self::call($url, $action, $payload, $ip, $timeout);
    }

    /* ---------- State & riwayat lokal (tabel rp_*, tidak ikut sinkron) ---------- */
    public static function ensureSchema(): void {
        static $done = false;
        if ($done || Cache::get('schema:replika:v1') === true) { $done = true; return; }
        db_exec("CREATE TABLE IF NOT EXISTS rp_state (k VARCHAR(60) NOT NULL PRIMARY KEY, v MEDIUMTEXT NULL, updated_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS rp_events (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            type VARCHAR(20) NOT NULL, level VARCHAR(10) NOT NULL DEFAULT 'info',
            message VARCHAR(500) NOT NULL, meta TEXT NULL, created_at DATETIME NOT NULL,
            KEY idx_rp_ev (type, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        Cache::put('schema:replika:v1', true, 86400);
        $done = true;
    }

    public static function state(string $k, string $default = ''): string {
        self::ensureSchema();
        $v = db_val("SELECT v FROM rp_state WHERE k = ?", [$k]);
        return $v === false || $v === null ? $default : (string) $v;
    }

    public static function setState(string $k, string $v): void {
        self::ensureSchema();
        db_exec("REPLACE INTO rp_state (k, v, updated_at) VALUES (?, ?, NOW())", [$k, $v]);
    }

    public static function event(string $type, string $level, string $message, array $meta = []): void {
        try {
            self::ensureSchema();
            db_insert('rp_events', ['type' => $type, 'level' => $level, 'message' => mb_substr($message, 0, 500), 'meta' => $meta ? json_encode($meta, JSON_UNESCAPED_UNICODE) : null, 'created_at' => date('Y-m-d H:i:s')]);
            if (random_int(1, 50) === 1) db_exec("DELETE FROM rp_events WHERE created_at < NOW() - INTERVAL 60 DAY");
        } catch (Throwable $e) { error_log('Replika event: ' . $e->getMessage()); }
    }

    public static function events(int $limit = 30, ?string $type = null): array {
        self::ensureSchema();
        $limit = max(1, min(200, $limit));
        return $type ? db_all("SELECT * FROM rp_events WHERE type = ? ORDER BY id DESC LIMIT $limit", [$type]) : db_all("SELECT * FROM rp_events ORDER BY id DESC LIMIT $limit");
    }

    /* ---------- Pengaturan (site_settings, ikut tersinkron ke VPS) ---------- */
    public static function settings(): array {
        try { settings_all(); } catch (Throwable $e) {
            return ['interval' => 5, 'threshold' => 3, 'stable' => 10, 'auto_failover' => false, 'auto_failback' => false, 'records' => '', 'cf_set' => false, 'pin_set' => false, 'domain_expiry' => '', 'vps_domain_expiry' => '', 'fresh' => true];
        }
        return [
            'interval' => max(1, min(60, (int) setting('rp_interval_min', '5'))),
            'threshold' => max(2, min(10, (int) setting('rp_fail_threshold', '3'))),
            'stable' => max(3, min(120, (int) setting('rp_stable_min', '10'))),
            'auto_failover' => setting('rp_auto_failover', '1') === '1',
            'auto_failback' => setting('rp_auto_failback', '1') === '1',
            'records' => setting('rp_cf_records'),
            'cf_set' => setting('rp_cf_token_enc') !== '',
            'pin_set' => setting('rp_pin_hash') !== '',
            'domain_expiry' => setting('rp_domain_expiry'),
            'vps_domain_expiry' => setting('rp_vps_domain_expiry'),
        ];
    }

    public static function encrypt(string $plain): string {
        $key = hash('sha256', 'rp-enc|' . self::secret(), true);
        $iv = random_bytes(12); $tag = '';
        $c = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        return base64_encode($iv . $tag . $c);
    }

    public static function decrypt(string $enc): string {
        $raw = base64_decode($enc, true);
        if ($raw === false || strlen($raw) < 29) return '';
        $key = hash('sha256', 'rp-enc|' . self::secret(), true);
        $p = openssl_decrypt(substr($raw, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($raw, 0, 12), substr($raw, 12, 16));
        return $p === false ? '' : $p;
    }

    /* ---------- Cloudflare ---------- */
    public static function cf(string $method, string $path, ?array $body = null): array {
        $token = self::decrypt(setting('rp_cf_token_enc'));
        if ($token === '') return ['success' => false, 'errors' => [['message' => 'Token Cloudflare belum diisi.']]];
        $ch = curl_init('https://api.cloudflare.com/client/v4' . $path);
        curl_setopt_array($ch, [CURLOPT_CUSTOMREQUEST => $method, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 8,
            CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $token, 'Content-Type: application/json']] + ($body !== null ? [CURLOPT_POSTFIELDS => json_encode($body)] : []));
        $r = curl_exec($ch); $err = curl_error($ch); curl_close($ch);
        $d = json_decode((string) $r, true);
        return is_array($d) ? $d : ['success' => false, 'errors' => [['message' => 'Cloudflare tidak merespons: ' . $err]]];
    }

    public static function cfError(array $r): string {
        return implode('; ', array_map(fn($e) => (string) ($e['message'] ?? 'error'), $r['errors'] ?? [])) ?: 'Gagal';
    }

    public static function mainHost(): string {
        $u = self::isReplica() ? (string) (self::node()['primary_url'] ?? '') : (setting('cc_site_url') ?: url(''));
        return strtolower((string) parse_url($u, PHP_URL_HOST));
    }

    /** Daftar record DNS yang dialihkan + ID zona Cloudflare. */
    public static function cfRecords(): array {
        $host = self::mainHost();
        if ($host === '') return ['ok' => false, 'error' => 'Alamat website utama belum diketahui.'];
        $names = array_values(array_filter(array_map('trim', explode(',', strtolower(self::settings()['records'] ?: ($host . ',www.' . preg_replace('/^www\./', '', $host)))))));
        $parts = explode('.', preg_replace('/^www\./', '', $host));
        $zone = null;
        for ($i = 0; $i < count($parts) - 1 && !$zone; $i++) {
            $r = self::cf('GET', '/zones?name=' . rawurlencode(implode('.', array_slice($parts, $i))));
            if (!empty($r['success']) && !empty($r['result'][0]['id'])) $zone = (string) $r['result'][0]['id'];
            elseif (empty($r['success'])) return ['ok' => false, 'error' => self::cfError($r)];
        }
        if (!$zone) return ['ok' => false, 'error' => 'Domain ' . $host . ' belum ada di akun Cloudflare.'];
        $recs = [];
        foreach ($names as $n) {
            $r = self::cf('GET', '/zones/' . $zone . '/dns_records?type=A&name=' . rawurlencode($n));
            foreach ($r['result'] ?? [] as $rec) $recs[] = ['id' => $rec['id'], 'name' => $rec['name'], 'content' => $rec['content'], 'proxied' => !empty($rec['proxied'])];
        }
        if (!$recs) return ['ok' => false, 'error' => 'Record A untuk ' . implode(', ', $names) . ' tidak ditemukan di Cloudflare.'];
        return ['ok' => true, 'zone' => $zone, 'records' => $recs];
    }

    public static function cfPoint(string $ip): array {
        if ((self::node()['dns_mode'] ?? '') === 'manual') {
            self::event('dns', 'warn', 'Mode DNS manual: arahkan record A domain ke ' . $ip . ' secara manual.');
            return ['ok' => true, 'records' => ['(manual) → ' . $ip]];
        }
        $info = self::cfRecords();
        if (!$info['ok']) return $info;
        $done = [];
        foreach ($info['records'] as $rec) {
            $r = self::cf('PATCH', '/zones/' . $info['zone'] . '/dns_records/' . $rec['id'], ['content' => $ip, 'proxied' => true, 'ttl' => 1]);
            if (empty($r['success'])) return ['ok' => false, 'error' => $rec['name'] . ': ' . self::cfError($r)];
            $done[] = $rec['name'];
        }
        return ['ok' => true, 'records' => $done];
    }

    /* ---------- Metrik server ---------- */
    public static function metrics(): array {
        $cpu = null;
        $read = static function () { $l = @file('/proc/stat'); if (!$l) return null; $p = preg_split('/\s+/', trim($l[0])); return [array_sum(array_slice($p, 1, 8)), (int) $p[4] + (int) ($p[5] ?? 0)]; };
        $a = $read();
        if ($a) { usleep(200000); $b = $read(); if ($b && $b[0] > $a[0]) $cpu = (int) round(100 * (1 - ($b[1] - $a[1]) / ($b[0] - $a[0]))); }
        $mem = null;
        $mi = @file_get_contents('/proc/meminfo');
        if ($mi && preg_match('/MemTotal:\s+(\d+)/', $mi, $t) && preg_match('/MemAvailable:\s+(\d+)/', $mi, $av)) $mem = ['total' => (int) $t[1] * 1024, 'pct' => (int) round(100 - $av[1] / $t[1] * 100)];
        $free = @disk_free_space(BASE_PATH); $total = @disk_total_space(BASE_PATH);
        $dbSize = 0;
        try { $dbSize = (int) db_val("SELECT COALESCE(SUM(data_length + index_length), 0) FROM information_schema.tables WHERE table_schema = DATABASE()"); } catch (Throwable $e) {}
        $load = function_exists('sys_getloadavg') ? (@sys_getloadavg() ?: [0]) : [0];
        return ['cpu' => $cpu, 'mem' => $mem, 'disk_pct' => $total ? (int) round(100 - $free / $total * 100) : null, 'disk_free' => (int) $free,
            'db_size' => $dbSize, 'load' => round((float) $load[0], 2), 'php' => PHP_VERSION, 'time' => date('c')];
    }

    /** Ringkasan node ini (dipakai panel + endpoint status). */
    public static function localStatus(): array {
        $dbOk = true;
        try { db_ping(); } catch (Throwable $e) { $dbOk = false; }
        $out = ['role' => self::role(), 'db' => $dbOk, 'metrics' => self::metrics(), 'host' => (string) ($_SERVER['HTTP_HOST'] ?? gethostname())];
        if (self::isReplica()) {
            $out += [
                'mode' => self::state('mode', 'normal'),
                'last_sync' => (int) self::state('last_sync_ok', '0'),
                'last_sync_try' => (int) self::state('last_sync_try', '0'),
                'last_sync_stats' => json_decode(self::state('last_sync_stats', '{}'), true),
                'primary_fails' => (int) self::state('primary_fails', '0'),
                'primary_stable' => (int) self::state('primary_stable', '0'),
                'primary_last' => json_decode(self::state('primary_last', '{}'), true),
                'failover_at' => (int) self::state('failover_at', '0'),
                'cron_last' => (int) self::state('cron_last', '0'),
                'primary_ip' => (string) (self::node()['primary_ip'] ?? ''),
                'vps_ip' => (string) (self::node()['vps_ip'] ?? ''),
                'events' => self::events(60),
            ];
        }
        return $out;
    }

    /* ---------- Log error PHP/server ---------- */
    public static function logFiles(): array {
        @is_dir(BASE_PATH . '/storage/logs') || @mkdir(BASE_PATH . '/storage/logs', 0750, true);
        $c = [BASE_PATH . '/error_log', BASE_PATH . '/storage/logs/php-error.log', (string) ini_get('error_log')];
        foreach ((array) (self::node()['log_files'] ?? []) as $f) $c[] = (string) $f;
        $out = [];
        foreach (array_unique(array_filter($c)) as $f) if (@is_file($f) && @is_readable($f)) $out[] = $f;
        return $out;
    }

    public static function logs(string $search = '', string $level = '', int $limit = 80): array {
        $groups = [];
        foreach (self::logFiles() as $f) {
            $size = (int) @filesize($f);
            $fh = @fopen($f, 'rb');
            if (!$fh) continue;
            if ($size > 600000) fseek($fh, $size - 600000);
            $data = (string) stream_get_contents($fh);
            fclose($fh);
            foreach (preg_split('/\r?\n(?=\[)/', $data) ?: [] as $entry) {
                if (!preg_match('/^\[([^\]]+)\]\s*(?:PHP\s+)?(?:(Fatal error|Parse error|Warning|Notice|Deprecated|Error|Strict Standards|Recoverable fatal error)\s*:\s*)?(.+)$/s', trim($entry), $m)) continue;
                $lvl = strtolower($m[2] !== '' ? $m[2] : 'info');
                $lvl = str_contains($lvl, 'fatal') || str_contains($lvl, 'parse') || $lvl === 'error' ? 'error' : ($lvl === 'warning' ? 'warning' : ($lvl === 'info' ? 'info' : 'notice'));
                $msg = trim(mb_substr($m[3], 0, 1200));
                if ($lvl === 'info' && preg_match('/SQLSTATE|DB error|Exception|Uncaught|gagal|failed|error/i', $msg)) $lvl = 'error';
                if ($level !== '' && $lvl !== $level) continue;
                if ($search !== '' && stripos($msg, $search) === false) continue;
                $key = md5($lvl . preg_replace('/\d+/', '#', mb_substr(strtok($msg, "\n"), 0, 300)));
                $ts = strtotime(preg_replace('/\s+[A-Za-z_\/]+$/', '', $m[1])) ?: 0;
                if (!isset($groups[$key])) $groups[$key] = ['level' => $lvl, 'message' => $msg, 'count' => 0, 'first' => $ts, 'last' => $ts, 'file' => basename($f)];
                $groups[$key]['count']++;
                $groups[$key]['last'] = max($groups[$key]['last'], $ts);
                $groups[$key]['first'] = min($groups[$key]['first'] ?: $ts, $ts);
            }
        }
        $groups = array_values($groups);
        usort($groups, fn($a, $b) => $b['last'] <=> $a['last']);
        return array_slice($groups, 0, max(1, min(300, $limit)));
    }

    public static function clearLogs(): int {
        $n = 0;
        foreach (self::logFiles() as $f) {
            $real = realpath($f);
            $allowed = str_starts_with((string) $real, (string) realpath(BASE_PATH)) || in_array($f, (array) (self::node()['log_files'] ?? []), true) || $f === ini_get('error_log');
            if ($allowed && @file_put_contents($f, '') !== false) $n++;
        }
        return $n;
    }

    /* ---------- SSL & masa aktif domain ---------- */
    public static function certDays(string $host): ?int {
        if ($host === '') return null;
        $ctx = stream_context_create(['ssl' => ['capture_peer_cert' => true, 'verify_peer' => false, 'verify_peer_name' => false, 'SNI_enabled' => true, 'peer_name' => $host]]);
        $c = @stream_socket_client('ssl://' . $host . ':443', $en, $es, 8, STREAM_CLIENT_CONNECT, $ctx);
        if (!$c) return null;
        $cert = stream_context_get_params($c)['options']['ssl']['peer_certificate'] ?? null;
        fclose($c);
        $info = $cert ? openssl_x509_parse($cert) : null;
        return $info ? (int) floor(((int) $info['validTo_time_t'] - time()) / 86400) : null;
    }

    public static function domainDays(string $host, string $manual = ''): ?int {
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $manual)) return (int) floor((strtotime($manual) - time()) / 86400);
        $host = preg_replace('/^www\./', '', $host);
        if ($host === '') return null;
        $ck = 'rp-rdap-' . md5($host);
        $cached = Cache::get($ck);
        if (is_string($cached)) return $cached === '' ? null : (int) floor((strtotime($cached) - time()) / 86400);
        $exp = '';
        $parts = explode('.', $host);
        for ($i = 0; $i < count($parts) - 1 && $exp === ''; $i++) {
            $ch = curl_init('https://rdap.org/domain/' . implode('.', array_slice($parts, $i)));
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_TIMEOUT => 12, CURLOPT_HTTPHEADER => ['Accept: application/rdap+json']]);
            $d = json_decode((string) curl_exec($ch), true); curl_close($ch);
            foreach ($d['events'] ?? [] as $ev) if (($ev['eventAction'] ?? '') === 'expiration') $exp = substr((string) $ev['eventDate'], 0, 10);
        }
        Cache::put($ck, $exp, 43200);
        return $exp === '' ? null : (int) floor((strtotime($exp) - time()) / 86400);
    }

    public static function expiryReport(): array {
        $main = self::mainHost();
        $vpsUrl = self::isReplica() ? (string) (self::node()['vps_url'] ?? '') : (string) (self::node()['vps_url'] ?? '');
        $vps = strtolower((string) parse_url($vpsUrl, PHP_URL_HOST));
        $s = self::settings();
        $rows = [];
        if ($main !== '') {
            $rows[] = ['label' => 'SSL ' . $main, 'days' => self::certDays($main)];
            $rows[] = ['label' => 'Domain ' . preg_replace('/^www\./', '', $main), 'days' => self::domainDays($main, $s['domain_expiry'])];
        }
        if ($vps !== '') {
            $rows[] = ['label' => 'SSL ' . $vps, 'days' => self::certDays($vps)];
            $rows[] = ['label' => 'Domain ' . $vps, 'days' => self::domainDays($vps, $s['vps_domain_expiry'])];
        }
        return $rows;
    }

    /** Peringatan WA 30/7/1 hari (sekali per ambang). */
    public static function expiryAlerts(): void {
        if (Cache::get('rp-expiry-ran-' . date('Ymd')) !== null) return;
        Cache::put('rp-expiry-ran-' . date('Ymd'), 1, 90000);
        $msgs = [];
        foreach (self::expiryReport() as $r) {
            if ($r['days'] === null) continue;
            foreach ([1, 7, 30] as $th) {
                if ($r['days'] <= $th) {
                    $k = 'rp_expiry_' . md5($r['label'] . $th);
                    if (setting($k) !== date('Y')) { set_setting($k, date('Y')); $msgs[] = '• ' . $r['label'] . ': ' . ($r['days'] < 0 ? '*SUDAH HABIS*' : 'habis dalam *' . $r['days'] . ' hari*'); }
                    break;
                }
            }
            if ($r['days'] > 30) foreach ([1, 7, 30] as $th) set_setting('rp_expiry_' . md5($r['label'] . $th), '');
        }
        if ($msgs) CommandCenter::sendWa("⏳ *PERINGATAN MASA AKTIF*\n" . implode("\n", $msgs) . "\n\nSegera perpanjang agar website tidak mati.");
    }
}
