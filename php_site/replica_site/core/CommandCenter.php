<?php
/**
 * Pusat Komando Superadmin: monitor server, deteksi serangan, cuaca, jadwal harian,
 * dan notifikasi WhatsApp (Fonnte) untuk peringatan & ringkasan harian.
 */
class CommandCenter {

    const PROBE_PATTERN = '#(\.\./|%2e%2e|union(?:\s|\+|%20|/\*\*/)+(?:all(?:\s|\+|%20)+)?select|<script|%3cscript|/etc/passwd|wp-login\.php|/wp-admin|xmlrpc\.php|/\.env|phpmyadmin|/\.git/|eval\(|base64_decode|sleep\(\d|benchmark\(|information_schema|/cgi-bin/|\.(?:bak|sql|swp|old)$|/vendor/phpunit|shell\.php|/boaform|/actuator)#i';

    /* ---------- Skema ---------- */
    public static function ensureSchema(): void {
        static $done = false;
        if ($done || Cache::get('schema:komando:v1') === true) { $done = true; return; }
        db_exec("CREATE TABLE IF NOT EXISTS cc_monitors (
            id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(80) NOT NULL,
            url VARCHAR(255) NOT NULL,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            last_status VARCHAR(10) NOT NULL DEFAULT 'unknown',
            last_code INT NOT NULL DEFAULT 0,
            last_ms INT NOT NULL DEFAULT 0,
            last_error VARCHAR(255) DEFAULT NULL,
            fail_count INT NOT NULL DEFAULT 0,
            last_checked_at DATETIME DEFAULT NULL,
            last_change_at DATETIME DEFAULT NULL,
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS cc_checks (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            monitor_id INT UNSIGNED NOT NULL DEFAULT 0,
            status VARCHAR(10) NOT NULL,
            code INT NOT NULL DEFAULT 0,
            ms INT NOT NULL DEFAULT 0,
            checked_at DATETIME NOT NULL,
            KEY idx_cc_checks (monitor_id, checked_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS cc_security_events (
            id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
            ip VARCHAR(45) NOT NULL,
            type VARCHAR(30) NOT NULL,
            path VARCHAR(255) DEFAULT NULL,
            user_agent VARCHAR(255) DEFAULT NULL,
            created_at DATETIME NOT NULL,
            KEY idx_cc_ev_ip (ip, created_at),
            KEY idx_cc_ev_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        Cache::put('schema:komando:v1', true, 86400);
        $done = true;
    }

    /* ---------- Pengaturan ---------- */
    public static function settings(): array {
        return [
            'targets' => setting('cc_wa_targets'),
            'summary_enabled' => setting('cc_summary_enabled', '1') === '1',
            'summary_time' => preg_match('/^\d{2}:\d{2}$/', setting('cc_summary_time')) ? setting('cc_summary_time') : '06:30',
            'city' => setting('cc_city') ?: (setting('kabupaten') ?: 'Jakarta'),
            'alert_down' => setting('cc_alert_down', '1') === '1',
            'alert_attack' => setting('cc_alert_attack', '1') === '1',
            'cooldown' => max(5, min(1440, (int) setting('cc_cooldown_min', '30'))),
            'flood' => max(30, min(5000, (int) setting('cc_flood_threshold', '150'))),
        ];
    }

    /** Nomor WA penerima: pengaturan Pusat Komando, atau nomor akun Super Admin. */
    public static function waTargets(): array {
        $out = [];
        foreach (preg_split('/[,;\s]+/', setting('cc_wa_targets')) ?: [] as $n) {
            $n = Fonnte::normalize($n);
            if (strlen($n) >= 9) $out[$n] = $n;
        }
        if (!$out) {
            foreach (db_all("SELECT u.phone FROM users u JOIN roles r ON r.id = u.role_id WHERE r.slug = 'super-admin' AND u.is_active = 1 AND u.phone IS NOT NULL AND u.phone <> ''") as $r) {
                $n = Fonnte::normalize((string) $r['phone']);
                if (strlen($n) >= 9) $out[$n] = $n;
            }
        }
        return array_slice(array_values($out), 0, 5);
    }

    public static function sendWa(string $message): array {
        if (!Fonnte::enabled()) return ['ok' => false, 'sent' => 0, 'error' => 'Fonnte belum aktif (Pengaturan > WhatsApp).'];
        $targets = self::waTargets();
        if (!$targets) return ['ok' => false, 'sent' => 0, 'error' => 'Belum ada nomor WhatsApp penerima.'];
        $sent = 0; $errors = [];
        foreach ($targets as $t) {
            $r = Fonnte::send($t, $message);
            if ($r['ok']) $sent++; else $errors[] = $t . ': ' . $r['error'];
        }
        try { log_activity('wa', 'komando', 'WA Pusat Komando ke ' . count($targets) . ' nomor: ' . $sent . ' terkirim' . ($errors ? ' | ' . implode('; ', $errors) : '')); } catch (Throwable $e) {}
        return ['ok' => $sent > 0, 'sent' => $sent, 'error' => implode('; ', $errors)];
    }

    /* ---------- Pencatatan permintaan mencurigakan (dipanggil App::run) ---------- */
    public static function inspectRequest(): void {
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
        $decoded = rawurldecode($uri);
        if (!preg_match(self::PROBE_PATTERN, $uri) && !preg_match(self::PROBE_PATTERN, $decoded)) return;
        try {
            $ip = Visitor::ip();
            $key = 'cc-probe-' . hash('sha256', $ip . date('YmdHi'));
            $n = (int) Cache::get($key, 0);
            if ($n >= 20) return;
            Cache::put($key, $n + 1, 90);
            self::ensureSchema();
            $type = preg_match('#union|select|information_schema|sleep\(|benchmark\(#i', $decoded) ? 'sql_injection'
                : (preg_match('#<script|eval\(|base64_decode#i', $decoded) ? 'xss_rce'
                : (preg_match('#\.\./|/etc/passwd#', $decoded) ? 'path_traversal' : 'scanner'));
            db_insert('cc_security_events', [
                'ip' => mb_substr($ip, 0, 45), 'type' => $type, 'path' => mb_substr($uri, 0, 255),
                'user_agent' => mb_substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255), 'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            error_log('CC inspect: ' . $e->getMessage());
        }
    }

    /** Host publik saja (cegah SSRF ke jaringan internal / metadata cloud). */
    public static function publicHost(string $host): bool {
        $host = trim($host, '[]');
        if ($host === '' || preg_match('/^(localhost|.*\.local|.*\.internal)$/i', $host)) return false;
        $ips = filter_var($host, FILTER_VALIDATE_IP) ? [$host] : (gethostbynamel($host) ?: []);
        if (!$ips) return false;
        foreach ($ips as $ip) {
            if (!filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) return false;
        }
        return true;
    }

    /* ---------- Pemeriksaan server ---------- */
    public static function httpCheck(string $url, int $timeout = 10): array {
        if (!preg_match('#^https?://#i', $url) || !function_exists('curl_init')) return ['status' => 'down', 'code' => 0, 'ms' => 0, 'error' => 'URL tidak valid'];
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true, CURLOPT_NOBODY => false, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 3,
            CURLOPT_CONNECTTIMEOUT => 6, CURLOPT_TIMEOUT => $timeout, CURLOPT_RANGE => '0-2048',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTP | CURLPROTO_HTTPS, CURLOPT_USERAGENT => 'DesaKomandoMonitor/1.0',
        ]);
        $t = microtime(true);
        curl_exec($ch);
        $ms = (int) round((microtime(true) - $t) * 1000);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_errno($ch) ? curl_error($ch) : '';
        curl_close($ch);
        $up = $err === '' && $code >= 200 && $code < 400 || $code === 206;
        return ['status' => $up ? 'up' : 'down', 'code' => $code, 'ms' => $ms, 'error' => $up ? '' : ($err ?: 'HTTP ' . $code)];
    }

    /** Kondisi server ini: database, disk, beban, PHP. */
    public static function selfStatus(): array {
        $t = microtime(true);
        $dbOk = true; $dbErr = '';
        try { db_ping(); db_val('SELECT 1'); } catch (Throwable $e) { $dbOk = false; $dbErr = mb_substr($e->getMessage(), 0, 160); }
        $dbMs = (int) round((microtime(true) - $t) * 1000);
        $free = @disk_free_space(BASE_PATH); $total = @disk_total_space(BASE_PATH);
        $load = function_exists('sys_getloadavg') ? (@sys_getloadavg() ?: [0]) : [0];
        $web = json_decode(setting('cc_self_web'), true) ?: [];
        return [
            'db' => $dbOk ? 'up' : 'down', 'db_ms' => $dbMs, 'db_error' => $dbErr,
            'disk_free' => $free ?: 0, 'disk_total' => $total ?: 0,
            'disk_pct' => $total ? (int) round(100 - ($free / $total * 100)) : 0,
            'load' => round((float) ($load[0] ?? 0), 2),
            'php' => PHP_VERSION,
            'memory' => (int) round(memory_get_usage(true) / 1048576),
            'web' => $web['status'] ?? 'unknown', 'web_ms' => (int) ($web['ms'] ?? 0), 'web_code' => (int) ($web['code'] ?? 0),
            'web_checked' => (string) ($web['at'] ?? ''),
        ];
    }

    public static function siteUrl(): string {
        $u = trim(setting('cc_site_url'));
        if ($u === '' && PHP_SAPI !== 'cli') $u = url('');
        return $u;
    }

    /* ---------- Siklus otomatis (cron / pseudo-cron) ---------- */
    public static function runCycle(bool $force = false): array {
        self::ensureSchema();
        if (Replica::isReplica() && Replica::state('mode', 'normal') !== 'failover') return ['skipped' => true, 'reason' => 'server cadangan (cermin)'];
        $last = (int) setting('cc_cron_last', '0');
        if (!$force && time() - $last < 240) return ['skipped' => true];
        set_setting('cc_cron_last', (string) time());
        $cfg = self::settings();
        $alerts = [];

        // 1) Website sendiri
        $site = self::siteUrl();
        if ($site !== '') {
            $r = self::httpCheck($site);
            $prev = json_decode(setting('cc_self_web'), true) ?: [];
            $fails = $r['status'] === 'down' ? (int) ($prev['fails'] ?? 0) + 1 : 0;
            set_setting('cc_self_web', json_encode($r + ['at' => date('Y-m-d H:i:s'), 'fails' => $fails, 'alerted' => $r['status'] === 'down' ? !empty($prev['alerted']) : false]));
            db_insert('cc_checks', ['monitor_id' => 0, 'status' => $r['status'], 'code' => $r['code'], 'ms' => $r['ms'], 'checked_at' => date('Y-m-d H:i:s')]);
            if ($cfg['alert_down']) {
                if ($fails === 2 && empty($prev['alerted'])) {
                    $alerts[] = "🚨 *WEBSITE DOWN*\n" . $site . "\nKode: " . ($r['code'] ?: '-') . " · " . $r['error'] . "\nWaktu: " . date('d/m/Y H:i') . " WIB";
                    $cur = json_decode(setting('cc_self_web'), true); $cur['alerted'] = true; set_setting('cc_self_web', json_encode($cur));
                } elseif ($r['status'] === 'up' && !empty($prev['alerted'])) {
                    $alerts[] = "✅ *WEBSITE PULIH*\n" . $site . "\nRespons " . $r['ms'] . " ms · " . date('d/m/Y H:i') . " WIB";
                }
            }
        }

        // 2) Database & disk
        $self = self::selfStatus();
        if ($self['disk_pct'] >= 95 && $cfg['alert_down'] && Cache::get('cc-alert-disk') === null) {
            Cache::put('cc-alert-disk', 1, 21600);
            $alerts[] = "⚠️ *RUANG DISK HAMPIR PENUH*\nTerpakai " . $self['disk_pct'] . "% · sisa " . self::bytes((float) $self['disk_free']);
        }

        // 3) Alamat lain yang dipantau
        foreach (db_all("SELECT * FROM cc_monitors WHERE is_active = 1 ORDER BY id LIMIT 30") as $m) {
            $r = self::httpCheck((string) $m['url']);
            $fails = $r['status'] === 'down' ? (int) $m['fail_count'] + 1 : 0;
            $status = $r['status'] === 'down' && $fails < 2 && $m['last_status'] === 'up' ? 'up' : $r['status'];
            $changed = $status !== $m['last_status'];
            db_update('cc_monitors', [
                'last_status' => $status, 'last_code' => $r['code'], 'last_ms' => $r['ms'], 'last_error' => mb_substr($r['error'], 0, 255) ?: null,
                'fail_count' => $fails, 'last_checked_at' => date('Y-m-d H:i:s'),
            ] + ($changed ? ['last_change_at' => date('Y-m-d H:i:s')] : []), 'id = ?', [(int) $m['id']]);
            db_insert('cc_checks', ['monitor_id' => (int) $m['id'], 'status' => $r['status'], 'code' => $r['code'], 'ms' => $r['ms'], 'checked_at' => date('Y-m-d H:i:s')]);
            if ($changed && $cfg['alert_down'] && $m['last_status'] !== 'unknown') {
                $alerts[] = $status === 'down'
                    ? "🚨 *TARGET DOWN: " . $m['name'] . "*\n" . $m['url'] . "\n" . $r['error'] . " · " . date('d/m/Y H:i') . " WIB"
                    : "✅ *TARGET PULIH: " . $m['name'] . "*\n" . $m['url'] . "\nRespons " . $r['ms'] . " ms";
            }
        }

        // 4) Serangan
        if ($cfg['alert_attack']) {
            foreach (self::threats(15) as $th) {
                if ($th['blocked']) continue;
                $ck = 'cc-alert-ip-' . hash('sha256', $th['ip'] . $th['kind']);
                if (Cache::get($ck) !== null) continue;
                Cache::put($ck, 1, $cfg['cooldown'] * 60);
                $alerts[] = "🛡️ *ANCAMAN TERDETEKSI*\nJenis: " . $th['label'] . "\nIP: " . $th['ip'] . "\nJumlah: " . $th['count'] . "x (15 menit terakhir)\nContoh: " . mb_substr($th['sample'], 0, 80) . "\n\nBuka Pusat Komando untuk memblokir IP: " . url('admin/komando');
            }
        }

        if ($alerts) self::sendWa(implode("\n\n━━━━━━━━━━\n\n", array_slice($alerts, 0, 6)) . "\n\n— Pusat Komando " . setting('village_name'));

        // 5) Ringkasan harian
        $summary = null;
        if ($cfg['summary_enabled'] && date('H:i') >= $cfg['summary_time'] && setting('cc_last_summary_date') !== date('Y-m-d')) {
            $tries = (int) Cache::get('cc-summary-try-' . date('Ymd'), 0) + 1;
            Cache::put('cc-summary-try-' . date('Ymd'), $tries, 86400);
            $summary = self::sendWa(self::summaryText());
            if ($summary['ok'] || $tries >= 3) {
                set_setting('cc_last_summary_date', date('Y-m-d'));
                set_setting('cc_last_summary_status', $summary['ok'] ? 'ok' : 'gagal: ' . mb_substr((string) $summary['error'], 0, 120));
            }
        }

        if (random_int(1, 20) === 1) {
            db_exec("DELETE FROM cc_checks WHERE checked_at < NOW() - INTERVAL 14 DAY");
            db_exec("DELETE FROM cc_security_events WHERE created_at < NOW() - INTERVAL 30 DAY");
        }
        return ['skipped' => false, 'alerts' => count($alerts), 'summary' => $summary];
    }

    /* ---------- Ancaman ---------- */
    public static function threats(int $minutes = 1440): array {
        self::ensureSchema();
        $since = date('Y-m-d H:i:s', time() - $minutes * 60);
        $out = [];
        $add = static function (string $ip, string $kind, string $label, int $count, string $last, string $sample, int $sev) use (&$out): void {
            if ($ip === '') return;
            $k = $ip . '|' . $kind;
            $out[$k] = ['ip' => $ip, 'kind' => $kind, 'label' => $label, 'count' => $count, 'last_at' => $last, 'sample' => $sample, 'severity' => $sev, 'blocked' => false];
        };
        foreach (db_all("SELECT ip_address ip, COUNT(*) n, MAX(created_at) last_at, MAX(description) sample FROM activity_logs
                         WHERE action = 'login_gagal' AND created_at >= ? GROUP BY ip_address HAVING n >= 5 ORDER BY n DESC LIMIT 20", [$since]) as $r) {
            $add((string) $r['ip'], 'bruteforce', 'Brute-force login', (int) $r['n'], (string) $r['last_at'], (string) $r['sample'], $r['n'] >= 15 ? 3 : 2);
        }
        foreach (db_all("SELECT ip, COUNT(*) n, MAX(created_at) last_at, MAX(id) last_id,
                                SUM(type = 'sql_injection') sqli, SUM(type = 'xss_rce') xss, SUM(type = 'path_traversal') trav
                         FROM cc_security_events WHERE created_at >= ? GROUP BY ip HAVING n >= 3 ORDER BY n DESC LIMIT 20", [$since]) as $r) {
            $label = $r['sqli'] > 0 ? 'Percobaan SQL injection' : ($r['xss'] > 0 ? 'Percobaan XSS / eksekusi kode' : ($r['trav'] > 0 ? 'Percobaan baca file sistem' : 'Pemindai celah (scanner)'));
            $sample = (string) db_val("SELECT path FROM cc_security_events WHERE id = ?", [(int) $r['last_id']]);
            $add((string) $r['ip'], 'probe', $label, (int) $r['n'], (string) $r['last_at'], $sample, ($r['sqli'] + $r['xss']) > 0 ? 3 : 2);
        }
        $flood = self::settings()['flood'];
        $fSince = date('Y-m-d H:i:s', time() - min($minutes, 10) * 60);
        foreach (db_all("SELECT ip_address ip, COUNT(*) n, MAX(visited_at) last_at, MAX(path) sample FROM visit_logs
                         WHERE visited_at >= ? GROUP BY ip_address HAVING n >= ? ORDER BY n DESC LIMIT 10", [$fSince, $flood]) as $r) {
            $add((string) $r['ip'], 'flood', 'Lonjakan akses (flood/DDoS)', (int) $r['n'], (string) $r['last_at'], (string) $r['sample'], 3);
        }
        if ($out) {
            $ips = array_values(array_unique(array_column($out, 'ip')));
            $blocked = array_column(db_all("SELECT ip FROM blocked_ips WHERE ip IN (" . implode(',', array_fill(0, count($ips), '?')) . ")", $ips), 'ip');
            foreach ($out as &$o) $o['blocked'] = in_array($o['ip'], $blocked, true);
            unset($o);
        }
        $out = array_values($out);
        usort($out, fn($a, $b) => [$b['severity'], $b['last_at']] <=> [$a['severity'], $a['last_at']]);
        return array_slice($out, 0, 25);
    }

    public static function recentEvents(int $limit = 12): array {
        self::ensureSchema();
        return db_all("SELECT ip, type, path, created_at FROM cc_security_events ORDER BY id DESC LIMIT " . max(1, min(50, $limit)));
    }

    /* ---------- Cuaca (Open-Meteo, tanpa API key) ---------- */
    public static function weather(): ?array {
        $city = self::settings()['city'];
        $key = 'cc-weather-' . md5($city);
        $cached = Cache::get($key);
        if (is_array($cached)) return $cached;
        $geo = Cache::get('cc-geo-' . md5($city));
        if (!is_array($geo)) {
            $g = self::getJson('https://geocoding-api.open-meteo.com/v1/search?count=1&language=id&name=' . rawurlencode($city));
            $res = $g['results'][0] ?? null;
            if (!$res) return null;
            $geo = ['lat' => (float) $res['latitude'], 'lon' => (float) $res['longitude'], 'name' => $res['name'] . (!empty($res['admin1']) ? ', ' . $res['admin1'] : '')];
            Cache::put('cc-geo-' . md5($city), $geo, 86400);
        }
        $f = self::getJson('https://api.open-meteo.com/v1/forecast?latitude=' . $geo['lat'] . '&longitude=' . $geo['lon']
            . '&current=temperature_2m,relative_humidity_2m,apparent_temperature,weather_code,wind_speed_10m'
            . '&daily=weather_code,temperature_2m_max,temperature_2m_min,precipitation_probability_max,uv_index_max'
            . '&timezone=' . rawurlencode(date_default_timezone_get()) . '&forecast_days=2');
        if (empty($f['current'])) return null;
        $days = [];
        foreach ([0, 1] as $i) {
            $code = (int) ($f['daily']['weather_code'][$i] ?? 0);
            $days[] = ['label' => $i === 0 ? 'Hari ini' : 'Besok', 'code' => $code, 'text' => self::wmo($code)[0], 'icon' => self::wmo($code)[1],
                'max' => round((float) ($f['daily']['temperature_2m_max'][$i] ?? 0)), 'min' => round((float) ($f['daily']['temperature_2m_min'][$i] ?? 0)),
                'rain' => (int) ($f['daily']['precipitation_probability_max'][$i] ?? 0), 'uv' => round((float) ($f['daily']['uv_index_max'][$i] ?? 0), 1)];
        }
        $c = $f['current'];
        $out = ['city' => $geo['name'], 'temp' => round((float) $c['temperature_2m']), 'feels' => round((float) $c['apparent_temperature']),
            'humidity' => (int) $c['relative_humidity_2m'], 'wind' => round((float) $c['wind_speed_10m']),
            'text' => self::wmo((int) $c['weather_code'])[0], 'icon' => self::wmo((int) $c['weather_code'])[1], 'days' => $days, 'at' => date('H:i')];
        Cache::put($key, $out, 1800);
        return $out;
    }

    private static function getJson(string $url): array {
        if (!function_exists('curl_init')) return [];
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 5, CURLOPT_TIMEOUT => 8, CURLOPT_USERAGENT => 'DesaKomando/1.0']);
        $body = curl_exec($ch);
        curl_close($ch);
        $d = json_decode((string) $body, true);
        return is_array($d) ? $d : [];
    }

    private static function wmo(int $c): array {
        if ($c === 0) return ['Cerah', 'bi-sun'];
        if ($c <= 2) return ['Cerah berawan', 'bi-cloud-sun'];
        if ($c === 3) return ['Berawan', 'bi-clouds'];
        if ($c <= 48) return ['Berkabut', 'bi-cloud-fog2'];
        if ($c <= 57) return ['Gerimis', 'bi-cloud-drizzle'];
        if ($c <= 67) return ['Hujan', 'bi-cloud-rain'];
        if ($c <= 77) return ['Salju', 'bi-snow'];
        if ($c <= 82) return ['Hujan lebat', 'bi-cloud-rain-heavy'];
        return ['Hujan petir', 'bi-cloud-lightning-rain'];
    }

    /* ---------- Jadwal & misi harian ---------- */
    public static function agendaToday(): array {
        try {
            return db_all("SELECT id, title, start_time, end_time, location, status FROM agendas
                           WHERE event_date = CURDATE() AND deleted_at IS NULL AND status <> 'dibatalkan' ORDER BY start_time IS NULL, start_time LIMIT 20");
        } catch (Throwable $e) { return []; }
    }

    public static function agendaUpcoming(): array {
        try {
            return db_all("SELECT id, title, event_date, start_time, location FROM agendas
                           WHERE event_date > CURDATE() AND event_date <= CURDATE() + INTERVAL 7 DAY AND deleted_at IS NULL AND status <> 'dibatalkan'
                           ORDER BY event_date, start_time LIMIT 5");
        } catch (Throwable $e) { return []; }
    }

    /** Tugas yang menunggu tindakan admin hari ini. */
    public static function missions(): array {
        $q = static function (string $sql): int { try { return (int) db_val($sql); } catch (Throwable $e) { return 0; } };
        return [
            ['key' => 'surat', 'label' => 'Permohonan surat baru', 'icon' => 'bi-envelope-paper', 'count' => $q("SELECT COUNT(*) FROM service_requests WHERE status = 'baru' AND deleted_at IS NULL"), 'href' => url('admin/permohonan')],
            ['key' => 'proses', 'label' => 'Surat sedang diproses', 'icon' => 'bi-hourglass-split', 'count' => $q("SELECT COUNT(*) FROM service_requests WHERE status = 'diproses' AND deleted_at IS NULL"), 'href' => url('admin/permohonan')],
            ['key' => 'aduan', 'label' => 'Pengaduan belum ditangani', 'icon' => 'bi-megaphone', 'count' => $q("SELECT COUNT(*) FROM complaints WHERE status = 'diterima' AND deleted_at IS NULL"), 'href' => url('admin/pengaduan')],
            ['key' => 'chat', 'label' => 'Live chat menunggu balasan', 'icon' => 'bi-chat-dots', 'count' => $q("SELECT COUNT(*) FROM chat_rooms WHERE status = 'open' AND unread_admin > 0"), 'href' => url('admin/chat')],
        ];
    }

    public static function stats(): array {
        $q = static function (string $sql, array $p = []): int { try { return (int) db_val($sql, $p); } catch (Throwable $e) { return 0; } };
        $day = date('Y-m-d H:i:s', time() - 86400);
        return [
            'visitors_today' => $q("SELECT COUNT(DISTINCT ip_address) FROM visit_logs WHERE visited_at >= CURDATE()"),
            'views_today' => $q("SELECT COUNT(*) FROM visit_logs WHERE visited_at >= CURDATE()"),
            'failed_logins' => $q("SELECT COUNT(*) FROM activity_logs WHERE action = 'login_gagal' AND created_at >= ?", [$day]),
            'probes' => $q("SELECT COUNT(*) FROM cc_security_events WHERE created_at >= ?", [$day]),
            'blocked' => $q("SELECT COUNT(*) FROM blocked_ips"),
            'uptime' => self::uptime(0),
        ];
    }

    public static function uptime(int $monitorId, int $hours = 24): ?float {
        try {
            $r = db_row("SELECT COUNT(*) n, SUM(status = 'up') up FROM cc_checks WHERE monitor_id = ? AND checked_at >= ?", [$monitorId, date('Y-m-d H:i:s', time() - $hours * 3600)]);
            return $r && (int) $r['n'] > 0 ? round((int) $r['up'] / (int) $r['n'] * 100, 1) : null;
        } catch (Throwable $e) { return null; }
    }

    /** Riwayat waktu respons (untuk grafik garis kecil). */
    public static function sparkline(int $monitorId, int $points = 36): array {
        try {
            $rows = db_all("SELECT status, ms FROM cc_checks WHERE monitor_id = ? ORDER BY id DESC LIMIT " . $points, [$monitorId]);
            return array_reverse(array_map(fn($r) => ['ms' => (int) $r['ms'], 'up' => $r['status'] === 'up'], $rows));
        } catch (Throwable $e) { return []; }
    }

    public static function monitors(): array {
        self::ensureSchema();
        $rows = db_all("SELECT * FROM cc_monitors ORDER BY id");
        foreach ($rows as &$m) { $m['uptime'] = self::uptime((int) $m['id']); $m['spark'] = self::sparkline((int) $m['id'], 24); }
        return $rows;
    }

    public static function activity(int $limit = 10): array {
        return db_all("SELECT l.action, l.module, l.description, l.ip_address, l.created_at, u.name FROM activity_logs l
                       LEFT JOIN users u ON u.id = l.user_id ORDER BY l.id DESC LIMIT " . max(1, min(30, $limit)));
    }

    /** Skor keamanan 0–100 bergaya game + pangkat. */
    public static function score(array $self, array $monitors, array $threats): array {
        $s = 100; $notes = [];
        if ($self['db'] !== 'up') { $s -= 35; $notes[] = 'Database bermasalah'; }
        if ($self['web'] === 'down') { $s -= 30; $notes[] = 'Website tidak merespons'; }
        $down = count(array_filter($monitors, fn($m) => $m['last_status'] === 'down'));
        if ($down) { $s -= min(30, $down * 10); $notes[] = $down . ' target down'; }
        $active = count(array_filter($threats, fn($t) => !$t['blocked']));
        if ($active) { $s -= min(35, $active * 7); $notes[] = $active . ' ancaman belum diblokir'; }
        if ($self['disk_pct'] >= 90) { $s -= 10; $notes[] = 'Disk hampir penuh'; }
        $bk = json_decode(setting('cc_last_backup'), true);
        if (!$bk || strtotime((string) ($bk['at'] ?? '')) < time() - 7 * 86400) { $s -= 8; $notes[] = 'Belum backup 7 hari'; }
        if (!Fonnte::enabled()) { $s -= 7; $notes[] = 'WhatsApp Fonnte nonaktif'; }
        if (time() - (int) setting('cc_cron_last', '0') > 1800) { $s -= 5; $notes[] = 'Cron pemantauan belum berjalan'; }
        $s = max(0, $s);
        $rank = $s >= 90 ? 'LEGENDA' : ($s >= 75 ? 'ELITE' : ($s >= 55 ? 'VETERAN' : ($s >= 35 ? 'PRAJURIT' : 'DARURAT')));
        return ['value' => $s, 'rank' => $rank, 'notes' => $notes];
    }

    /* ---------- Pesan ringkasan harian ---------- */
    public static function summaryText(): string {
        $hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][(int) date('w')];
        $lines = ["🎯 *RINGKASAN HARIAN — PUSAT KOMANDO*", setting('village_name'), $hari . ', ' . tgl_id(date('Y-m-d')), ''];
        $agenda = self::agendaToday();
        $lines[] = '📅 *Misi Hari Ini (Agenda)*';
        if ($agenda) foreach ($agenda as $a) $lines[] = '• ' . ($a['start_time'] ? substr((string) $a['start_time'], 0, 5) . ' ' : '') . $a['title'] . ($a['location'] ? ' — ' . $a['location'] : '');
        else $lines[] = '• Tidak ada agenda terjadwal.';
        $lines[] = '';
        $todo = array_filter(self::missions(), fn($m) => $m['count'] > 0);
        $lines[] = '📋 *Tugas Menunggu*';
        if ($todo) foreach ($todo as $m) $lines[] = '• ' . $m['label'] . ': *' . $m['count'] . '*';
        else $lines[] = '• Semua beres 👍';
        $lines[] = '';
        $w = self::weather();
        if ($w) {
            $lines[] = '🌦️ *Cuaca ' . $w['city'] . '*';
            foreach ($w['days'] as $d) $lines[] = '• ' . $d['label'] . ': ' . $d['text'] . ', ' . $d['min'] . '–' . $d['max'] . '°C, peluang hujan ' . $d['rain'] . '%';
            $lines[] = '';
        }
        $self = self::selfStatus();
        $st = self::stats();
        $lines[] = '🖥️ *Status Server*';
        $lines[] = '• Website: ' . ($self['web'] === 'down' ? '🔴 DOWN' : ($self['web'] === 'up' ? '🟢 Aktif (' . $self['web_ms'] . ' ms)' : '⚪ Belum dicek'));
        $lines[] = '• Database: ' . ($self['db'] === 'up' ? '🟢 Normal' : '🔴 Bermasalah');
        $lines[] = '• Uptime 24 jam: ' . ($st['uptime'] !== null ? $st['uptime'] . '%' : '-');
        $lines[] = '• Disk terpakai: ' . $self['disk_pct'] . '%';
        foreach (db_all("SELECT name, last_status FROM cc_monitors WHERE is_active = 1 LIMIT 10") as $m) $lines[] = '• ' . $m['name'] . ': ' . ($m['last_status'] === 'down' ? '🔴 DOWN' : '🟢 Aktif');
        $lines[] = '';
        $lines[] = '🛡️ *Keamanan 24 jam*';
        $lines[] = '• Login gagal: ' . $st['failed_logins'] . ' · Permintaan mencurigakan: ' . $st['probes'];
        $lines[] = '• Ancaman aktif: ' . count(array_filter(self::threats(), fn($t) => !$t['blocked']));
        $lines[] = '';
        $lines[] = '👥 Pengunjung hari ini: ' . $st['visitors_today'];
        $lines[] = '';
        $lines[] = '🔗 ' . url('admin/komando');
        return implode("\n", $lines);
    }

    public static function bytes(float $b): string {
        $u = ['B', 'KB', 'MB', 'GB', 'TB']; $i = 0;
        while ($b >= 1024 && $i < 4) { $b /= 1024; $i++; }
        return round($b, 1) . ' ' . $u[$i];
    }

    /** Data lengkap untuk dasbor (JSON). */
    public static function snapshot(): array {
        self::ensureSchema();
        $self = self::selfStatus();
        $monitors = self::monitors();
        $threats = self::threats();
        $bk = json_decode(setting('cc_last_backup'), true) ?: null;
        $mg = json_decode(setting('cc_last_migration'), true) ?: null;
        return [
            'now' => date('c'),
            'self' => $self + ['url' => self::siteUrl(), 'uptime' => self::uptime(0), 'spark' => self::sparkline(0)],
            'stats' => self::stats(),
            'monitors' => $monitors,
            'threats' => $threats,
            'events' => self::recentEvents(),
            'agenda' => self::agendaToday(),
            'upcoming' => self::agendaUpcoming(),
            'missions' => self::missions(),
            'activity' => self::activity(),
            'weather' => self::weather(),
            'score' => self::score($self, $monitors, $threats),
            'backup' => $bk, 'migration' => $mg,
            'cron_last' => (int) setting('cc_cron_last', '0'),
            'wa' => ['enabled' => Fonnte::enabled(), 'targets' => array_map(fn($n) => substr($n, 0, 4) . '••••' . substr($n, -3), self::waTargets())],
            'summary_last' => setting('cc_last_summary_date'),
            'summary_status' => setting('cc_last_summary_status', 'ok'),
        ];
    }
}
