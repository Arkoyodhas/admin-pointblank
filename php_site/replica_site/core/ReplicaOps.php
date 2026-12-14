<?php
/** Penjaga di VPS: cek utama tiap menit, sinkron berkala, failover & failback via Cloudflare. */
class ReplicaOps {

    public static function lock() {
        $fh = @fopen(Replica::dir() . '/cron.lock', 'c');
        if (!$fh || !flock($fh, LOCK_EX | LOCK_NB)) return null;
        return $fh;
    }

    /** Cek website utama langsung ke IP hosting (bukan lewat Cloudflare). */
    public static function checkPrimary(): array {
        $r = Replica::callPeer('health', [], 20);
        $ok = !empty($r['ok']) && !empty($r['db']);
        $res = ['ok' => $ok, 'ms' => (int) ($r['ms'] ?? 0), 'error' => $ok ? '' : ($r['error'] ?? (!empty($r['ok']) ? 'Database utama bermasalah' : 'tidak merespons')), 'at' => time(), 'metrics' => $r['metrics'] ?? null];
        Replica::setState('primary_last', json_encode($res));
        return $res;
    }

    public static function tick(bool $forceSync = false): array {
        if (!Replica::isReplica()) return ['ok' => false, 'error' => 'Node ini bukan server cadangan.'];
        $lock = self::lock();
        if (!$lock) return ['ok' => true, 'skipped' => 'masih berjalan'];
        try {
            Replica::setState('cron_last', (string) time());
            $s = Replica::settings();
            $mode = Replica::state('mode', 'normal');
            $p = self::checkPrimary();
            $out = ['mode' => $mode, 'primary' => $p['ok']];
            if ($mode === 'normal') {
                if ($p['ok']) {
                    Replica::setState('primary_fails', '0');
                    $due = $forceSync || !empty($s['fresh']) || Replica::state('sync_now') === '1' || time() - (int) Replica::state('last_sync_try', '0') >= $s['interval'] * 60 - 20;
                    if ($due) $out['sync'] = self::sync();
                } else {
                    $fails = (int) Replica::state('primary_fails', '0') + 1;
                    Replica::setState('primary_fails', (string) $fails);
                    Replica::event('check', 'warn', 'Utama gagal dicek (' . $fails . '/' . $s['threshold'] . '): ' . $p['error']);
                    if ($fails >= $s['threshold'] && $s['auto_failover']) $out['failover'] = self::failover(false, $p['error']);
                }
            } else {
                $stable = $p['ok'] ? (int) Replica::state('primary_stable', '0') + 1 : 0;
                Replica::setState('primary_stable', (string) $stable);
                if ($p['ok'] && $stable >= $s['stable'] && $s['auto_failback']) $out['failback'] = self::failback(false);
                try { Replica::expiryAlerts(); } catch (Throwable $e) {}
            }
            return ['ok' => true] + $out;
        } finally {
            flock($lock, LOCK_UN); fclose($lock);
        }
    }

    public static function sync(): array {
        Replica::setState('sync_now', '0');
        try {
            $st = ReplicaSync::pull();
            Replica::setState('last_sync_ok', (string) time());
            Replica::setState('last_sync_stats', json_encode($st, JSON_UNESCAPED_UNICODE));
            Replica::setState('sync_fail_alerted', '0');
            if ($st['tables'] || $st['files'] || $st['errors']) {
                Replica::event('sync', $st['errors'] ? 'warn' : 'ok', 'Sinkron: ' . $st['tables'] . ' tabel, ' . $st['rows'] . ' baris, ' . $st['files'] . ' file' . ($st['errors'] ? ' · ' . count($st['errors']) . ' catatan' : ''), $st);
            }
            return ['ok' => true] + $st;
        } catch (Throwable $e) {
            Replica::event('sync', 'error', 'Sinkron gagal: ' . $e->getMessage());
            $lag = time() - (int) Replica::state('last_sync_ok', '0');
            if ($lag > 3600 && Replica::state('sync_fail_alerted') !== '1') {
                Replica::setState('sync_fail_alerted', '1');
                self::wa("⚠️ *SINKRON SERVER CADANGAN GAGAL*\nData VPS tertinggal " . self::lagText($lag) . ".\n" . mb_substr($e->getMessage(), 0, 200));
            }
            return ['ok' => false, 'error' => $e->getMessage()];
        }
    }

    public static function failover(bool $manual, string $reason = ''): array {
        if (Replica::state('mode', 'normal') === 'failover') return ['ok' => true, 'message' => 'Sudah dalam mode cadangan.'];
        $vpsIp = (string) (Replica::node()['vps_ip'] ?? '');
        if (!filter_var($vpsIp, FILTER_VALIDATE_IP)) return ['ok' => false, 'error' => 'IP VPS belum diisi.'];
        ReplicaSync::bumpAutoIncrement();
        $r = Replica::cfPoint($vpsIp);
        if (!$r['ok']) {
            Replica::event('failover', 'error', 'Gagal mengalihkan DNS ke VPS: ' . $r['error']);
            self::wa("🚨 *WEBSITE UTAMA DOWN* — pengalihan ke VPS GAGAL!\n" . $r['error'] . "\nPeriksa token Cloudflare.");
            return $r;
        }
        Replica::setState('mode', 'failover');
        Replica::setState('failover_at', (string) time());
        Replica::setState('primary_stable', '0');
        $lag = time() - (int) Replica::state('last_sync_ok', '0');
        Replica::event('failover', 'error', ($manual ? 'Pindah manual ke VPS' : 'Failover otomatis ke VPS') . ($reason ? ': ' . $reason : ''), ['records' => $r['records'], 'lag' => $lag]);
        self::wa("🚨 *" . ($manual ? 'PINDAH MANUAL' : 'WEBSITE UTAMA DOWN') . " — PINDAH KE VPS*\n" . ($reason ? 'Penyebab: ' . $reason . "\n" : '')
            . "Website kini dilayani server cadangan.\nData terakhir tersinkron: " . self::lagText($lag) . " lalu.\nWaktu: " . date('d/m/Y H:i') . ' WIB');
        return ['ok' => true, 'message' => 'Pengunjung dialihkan ke VPS.'];
    }

    public static function failback(bool $manual): array {
        if (Replica::state('mode', 'normal') !== 'failover') return ['ok' => true, 'message' => 'Website sudah dilayani server utama.'];
        $p = self::checkPrimary();
        if (!$p['ok']) return ['ok' => false, 'error' => 'Server utama belum sehat: ' . $p['error']];
        $primaryIp = (string) (Replica::node()['primary_ip'] ?? '');
        if (!filter_var($primaryIp, FILTER_VALIDATE_IP)) return ['ok' => false, 'error' => 'IP server utama belum diisi.'];
        $since = (int) Replica::state('failover_at', (string) time());
        Replica::event('failback', 'info', 'Menyalin balik data ke server utama...');
        $st = ReplicaSync::pushBack($since);
        if ($st['errors']) {
            Replica::event('failback', 'error', 'Salin balik belum lengkap: ' . implode('; ', array_slice($st['errors'], 0, 3)), $st);
            if (!$manual) {
                if (Replica::state('failback_alerted') !== date('YmdH')) { Replica::setState('failback_alerted', date('YmdH')); self::wa("⚠️ *SALIN BALIK DATA BELUM BERHASIL*\nWebsite tetap di VPS sampai data aman.\n" . mb_substr($st['errors'][0], 0, 200)); }
                return ['ok' => false, 'error' => 'Salin balik gagal, tetap di VPS.', 'stats' => $st];
            }
        }
        $r = Replica::cfPoint($primaryIp);
        if (!$r['ok']) { Replica::event('failback', 'error', 'Gagal mengembalikan DNS: ' . $r['error']); return $r; }
        $dur = time() - $since;
        Replica::setState('mode', 'normal');
        Replica::setState('primary_fails', '0');
        Replica::setState('sync_now', '1');
        Replica::event('failback', 'ok', ($manual ? 'Kembali manual' : 'Kembali otomatis') . ' ke server utama setelah ' . self::lagText($dur) . '. Disalin: ' . $st['rows'] . ' baris, ' . $st['files'] . ' file, bentrok ' . $st['conflicts'], $st + ['duration' => $dur]);
        self::wa("✅ *KEMBALI KE SERVER UTAMA*\nGangguan berlangsung " . self::lagText($dur) . ".\nData disalin balik: " . $st['rows'] . ' baris (' . $st['inserted'] . ' baru, ' . $st['updated'] . ' diperbarui), ' . $st['files'] . " file.\n" . ($st['conflicts'] ? '⚠️ ' . $st['conflicts'] . " bentrokan data (lihat riwayat).\n" : '') . date('d/m/Y H:i') . ' WIB');
        return ['ok' => true, 'message' => 'Kembali ke server utama.', 'stats' => $st];
    }

    /** Uji coba failover tanpa mengubah DNS. */
    public static function test(): array {
        $steps = [];
        $add = static function (string $label, bool $ok, string $note = '') use (&$steps) { $steps[] = ['label' => $label, 'ok' => $ok, 'note' => $note]; };
        $p = self::checkPrimary();
        $add('Server utama bisa dihubungi VPS', $p['ok'], $p['ok'] ? $p['ms'] . ' ms' : $p['error']);
        $cf = Replica::cfRecords();
        $add('Token Cloudflare & record DNS', $cf['ok'], $cf['ok'] ? implode(', ', array_map(fn($r) => $r['name'] . ' → ' . $r['content'] . ($r['proxied'] ? ' (proxy)' : ' (TANPA proxy)'), $cf['records'])) : $cf['error']);
        if ($cf['ok']) $add('Record memakai proxy Cloudflare (pindah ±1 menit)', !in_array(false, array_column($cf['records'], 'proxied'), true), 'Aktifkan awan oranye di Cloudflare bila belum.');
        $vpsIp = (string) (Replica::node()['vps_ip'] ?? '');
        $add('IP VPS terisi', (bool) filter_var($vpsIp, FILTER_VALIDATE_IP), $vpsIp);
        $lag = time() - (int) Replica::state('last_sync_ok', '0');
        $add('Data VPS terbaru', $lag < Replica::settings()['interval'] * 60 * 3, 'tertinggal ' . self::lagText($lag));
        $dbOk = true; try { db_ping(); } catch (Throwable $e) { $dbOk = false; }
        $add('Database VPS aktif', $dbOk);
        $add('WhatsApp Fonnte aktif', Fonnte::enabled());
        $allOk = !in_array(false, array_column($steps, 'ok'), true);
        Replica::event('test', $allOk ? 'ok' : 'warn', 'Uji coba failover: ' . ($allOk ? 'SIAP' : 'ada yang perlu dibenahi'), ['steps' => $steps]);
        self::wa("🧪 *UJI COBA FAILOVER (simulasi)*\n" . implode("\n", array_map(fn($s) => ($s['ok'] ? '✅ ' : '❌ ') . $s['label'] . ($s['note'] ? ' — ' . $s['note'] : ''), $steps)) . "\n\nDNS tidak diubah.");
        return ['ok' => true, 'ready' => $allOk, 'steps' => $steps];
    }

    public static function lagText(int $s): string {
        if ($s > 86400 * 365) return 'belum pernah';
        return $s < 90 ? $s . ' detik' : ($s < 5400 ? round($s / 60) . ' menit' : ($s < 172800 ? round($s / 3600, 1) . ' jam' : round($s / 86400) . ' hari'));
    }

    public static function wa(string $msg): void {
        if (!empty(Replica::settings()['fresh'])) return;
        try { CommandCenter::sendWa($msg . "\n\n— Server Cadangan " . setting('village_name')); } catch (Throwable $e) { error_log('Replika WA: ' . $e->getMessage()); }
    }

    /** Jalankan perintah di VPS (dari panel utama, endpoint, atau WhatsApp). */
    public static function command(string $action, array $args = []): array {
        switch ($action) {
            case 'set_node':
                $ips = array_filter(['primary_ip' => (string) ($args['primary_ip'] ?? ''), 'vps_ip' => (string) ($args['vps_ip'] ?? '')], fn($v) => filter_var($v, FILTER_VALIDATE_IP));
                if ($ips) Replica::saveNode($ips);
                return ['ok' => true, 'message' => 'IP server diperbarui.'];
            case 'status': return ['ok' => true, 'status' => Replica::localStatus()];
            case 'sync_now':
                if (Replica::state('mode', 'normal') !== 'normal') return ['ok' => false, 'error' => 'Sedang mode cadangan; sinkron ditunda sampai kembali ke utama.'];
                $lock = self::lock();
                if (!$lock) { Replica::setState('sync_now', '1'); return ['ok' => true, 'message' => 'Sinkron sedang berjalan.']; }
                try { $r = self::sync(); } finally { flock($lock, LOCK_UN); fclose($lock); }
                return $r['ok'] ? ['ok' => true, 'message' => 'Sinkron selesai: ' . $r['tables'] . ' tabel, ' . $r['rows'] . ' baris, ' . $r['files'] . ' file.'] : $r;
            case 'failover': return self::failover(true, 'Perintah Super Admin');
            case 'failback': return self::failback(true);
            case 'test': return self::test();
            default: return ['ok' => false, 'error' => 'Perintah tidak dikenal'];
        }
    }

    public static function statusText(array $local, ?array $peer): string {
        $rep = $local['role'] === 'replica' ? $local : ($peer['status'] ?? null);
        $mode = $rep['mode'] ?? 'normal';
        $lines = ['📡 *STATUS SERVER* — ' . date('d/m H:i')];
        $lines[] = 'Melayani pengunjung: *' . ($mode === 'failover' ? 'VPS (CADANGAN)' : 'UTAMA (shared hosting)') . '*';
        $pl = $rep['primary_last'] ?? null;
        $lines[] = '• Utama: ' . ($local['role'] === 'primary' ? '🟢 aktif' : (!empty($pl['ok']) ? '🟢 aktif (' . $pl['ms'] . ' ms)' : '🔴 tidak merespons'));
        $lines[] = '• VPS: ' . ($rep ? '🟢 aktif' . (isset($rep['metrics']['cpu']) ? ' · CPU ' . $rep['metrics']['cpu'] . '%' : '') . (isset($rep['metrics']['mem']['pct']) ? ' · RAM ' . $rep['metrics']['mem']['pct'] . '%' : '') . (isset($rep['metrics']['disk_pct']) ? ' · Disk ' . $rep['metrics']['disk_pct'] . '%' : '') : '🔴 tidak merespons');
        if ($rep) $lines[] = '• Sinkron terakhir: ' . ($rep['last_sync'] ? self::lagText(time() - (int) $rep['last_sync']) . ' lalu' : 'belum pernah');
        return implode("\n", $lines);
    }
}
