<?php
/** Sinkron data: utama → VPS (tarik berkala) dan VPS → utama (salin balik setelah gangguan). */
class ReplicaSync {
    const FILE_SKIP = ['config/config.php', 'storage/replika', 'storage/sessions', 'storage/cache', 'storage/migrasi', 'storage/backups', 'storage/updates', 'storage/logs', 'uploads/cache', 'uploads/tmp', '.git', '.ruff_cache', '.well-known/acme-challenge'];
    const CHUNK = 400;

    public static function syncedTable(string $t): bool {
        return !str_starts_with($t, 'rp_') && !in_array($t, ['request_rate_limits', 'cc_checks', 'cc_security_events'], true);
    }

    /* ---------- Bantuan tabel ---------- */
    public static function q(string $t): string { return '`' . str_replace('`', '``', $t) . '`'; }

    public static function tables(): array {
        return array_values(array_filter(array_map(fn($r) => (string) array_values($r)[0], db_all("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")), [self::class, 'syncedTable']));
    }

    /** Info kolom: daftar kolom, PK, PK integer, kolom waktu. */
    public static function info(string $t): array {
        $cols = []; $pk = []; $pkInt = false; $types = [];
        foreach (db_all("SHOW COLUMNS FROM " . self::q($t)) as $c) {
            if (stripos((string) $c['Extra'], 'GENERATED') !== false) continue;
            $cols[] = $c['Field']; $types[] = $c['Field'] . ':' . preg_replace('/\b(tinyint|smallint|mediumint|int|bigint)\((?!1\))\d+\)/i', '$1', strtolower((string) $c['Type']));
            if ($c['Key'] === 'PRI') { $pk[] = $c['Field']; $pkInt = preg_match('/int/i', (string) $c['Type']) === 1; }
        }
        if (count($pk) !== 1) $pkInt = false;
        return ['cols' => $cols, 'pk' => $pk, 'pk_int' => $pkInt, 'updated' => in_array('updated_at', $cols, true), 'created' => in_array('created_at', $cols, true), 'shape' => md5(implode('|', $types))];
    }

    /** Tanda tangan isi tabel yang sama di MySQL/MariaDB mana pun. */
    public static function signatureOf(string $t, array $info): string {
        if (!$info['cols']) return '0';
        $concat = 'CONCAT_WS(0x1f,' . implode(',', array_map(fn($c) => 'COALESCE(' . self::q($c) . ",'\\\\N')", $info['cols'])) . ')';
        $r = db_row("SELECT COUNT(*) n, COALESCE(BIT_XOR(CRC32($concat)), 0) x FROM " . self::q($t));
        return $r['n'] . ':' . $r['x'];
    }

    public static function encodeRow(array $row): array {
        foreach ($row as $k => $v) if ($v !== null && !mb_check_encoding((string) $v, 'UTF-8')) $row[$k] = ['b64' => base64_encode((string) $v)];
        return $row;
    }

    public static function decodeRow(array $row): array {
        foreach ($row as $k => $v) if (is_array($v) && isset($v['b64'])) $row[$k] = base64_decode((string) $v['b64']);
        return $row;
    }

    /* ---------- Sisi UTAMA (dipanggil VPS) ---------- */
    public static function manifest(): array {
        $out = [];
        foreach (self::tables() as $t) {
            $i = self::info($t);
            $pkMax = $i['pk_int'] ? (int) db_val("SELECT COALESCE(MAX(" . self::q($i['pk'][0]) . "), 0) FROM " . self::q($t)) : 0;
            $out[$t] = ['sig' => self::signatureOf($t, $i), 'shape' => $i['shape'], 'pk_max' => $pkMax];
        }
        return $out;
    }

    public static function ddl(string $t): string {
        if (!self::syncedTable($t)) return '';
        $d = (string) (db_row("SHOW CREATE TABLE " . self::q($t))['Create Table'] ?? '');
        return preg_replace('/ AUTO_INCREMENT=\d+/', '', $d);
    }

    /** Baris tabel: mode 'all' (per halaman PK/offset) atau 'delta' (PK > x atau updated_at >= waktu). */
    public static function rows(string $t, array $p): array {
        if (!self::syncedTable($t)) return [];
        $i = self::info($t);
        $cols = implode(',', array_map([self::class, 'q'], $i['cols']));
        $lim = self::CHUNK;
        if ($i['pk_int']) {
            $k = self::q($i['pk'][0]);
            $after = (int) ($p['after'] ?? 0);
            if (($p['mode'] ?? 'all') === 'delta') {
                $since = (string) ($p['since'] ?? '');
                $rows = $i['updated'] && $since !== ''
                    ? db_all("SELECT $cols FROM " . self::q($t) . " WHERE ($k > ? OR updated_at >= ?) AND $k > ? ORDER BY $k LIMIT $lim", [(int) ($p['pk_max'] ?? 0), $since, $after])
                    : db_all("SELECT $cols FROM " . self::q($t) . " WHERE $k > ? AND $k > ? ORDER BY $k LIMIT $lim", [(int) ($p['pk_max'] ?? 0), $after]);
            } else {
                $rows = db_all("SELECT $cols FROM " . self::q($t) . " WHERE $k > ? ORDER BY $k LIMIT $lim", [$after]);
            }
        } else {
            $order = $i['pk'] ? ' ORDER BY ' . implode(',', array_map([self::class, 'q'], $i['pk'])) : '';
            $rows = db_all("SELECT $cols FROM " . self::q($t) . "$order LIMIT $lim OFFSET " . max(0, (int) ($p['offset'] ?? 0)));
        }
        return array_map([self::class, 'encodeRow'], $rows);
    }

    public static function fileManifest(): array {
        $root = realpath(BASE_PATH);
        $out = [];
        $it = new RecursiveIteratorIterator(new RecursiveCallbackFilterIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), function ($f) use ($root) {
            $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($root) + 1));
            return !self::skipPath($rel);
        }));
        foreach ($it as $f) {
            if (!$f->isFile()) continue;
            $out[str_replace('\\', '/', substr($f->getPathname(), strlen($root) + 1))] = [$f->getSize(), $f->getMTime()];
        }
        return $out;
    }

    public static function skipPath(string $rel): bool {
        if ($rel === '' || str_contains($rel, '..') || basename($rel) === 'error_log' || str_ends_with($rel, '.log')) return true;
        foreach (self::FILE_SKIP as $s) if ($rel === $s || str_starts_with($rel, $s . '/')) return true;
        return false;
    }

    public static function safePath(string $rel): ?string {
        $rel = ltrim(str_replace('\\', '/', $rel), '/');
        if (self::skipPath($rel) || preg_match('#(^|/)\.\.?(/|$)#', $rel)) return null;
        return BASE_PATH . '/' . $rel;
    }

    /* ---------- Sisi VPS: tarik dari utama ---------- */
    private static function callPrimary(string $action, array $payload = [], int $timeout = 90) {
        return Replica::callPeer($action, $payload, $timeout);
    }

    public static function pull(int $budget = 150): array {
        @set_time_limit($budget + 60);
        $start = time();
        $stats = ['tables' => 0, 'rows' => 0, 'files' => 0, 'deleted_files' => 0, 'rebuilt' => [], 'errors' => []];
        Replica::setState('last_sync_try', (string) time());
        $m = self::callPrimary('manifest', [], 120);
        if (empty($m['ok'])) throw new RuntimeException('Manifest gagal: ' . ($m['error'] ?? 'tidak diketahui'));
        $pdo = Migration::longSession();
        $pdo->exec('SET FOREIGN_KEY_CHECKS=0');
        $local = array_flip(array_map(fn($r) => (string) array_values($r)[0], db_all("SHOW FULL TABLES WHERE Table_type = 'BASE TABLE'")));
        $lastSince = date('Y-m-d H:i:s', max(0, (int) Replica::state('last_sync_ok', '0') - 600));
        $pkSeen = json_decode(Replica::state('pk_max', '{}'), true) ?: [];
        foreach ($m['tables'] as $t => $remote) {
            if (!self::syncedTable($t) || !preg_match('/^[A-Za-z0-9_$]+$/', $t)) continue;
            if (time() - $start > $budget) { $stats['errors'][] = 'Waktu habis, dilanjutkan sinkron berikutnya.'; break; }
            try {
                $info = isset($local[$t]) ? self::info($t) : null;
                if (!$info || $info['shape'] !== $remote['shape']) {
                    $ddl = self::callPrimary('ddl', ['table' => $t]);
                    if (empty($ddl['ddl'])) throw new RuntimeException('DDL kosong');
                    db()->exec('DROP TABLE IF EXISTS ' . self::q($t));
                    db()->exec((string) $ddl['ddl']);
                    $info = self::info($t);
                    $stats['rebuilt'][] = $t;
                } elseif (self::signatureOf($t, $info) === $remote['sig']) continue;
                $stats['tables']++;
                if ($info['pk_int'] && !in_array($t, $stats['rebuilt'], true)) {
                    if (isset($pkSeen[$t])) db_exec("DELETE FROM " . self::q($t) . " WHERE " . self::q($info['pk'][0]) . " > ?", [(int) $pkSeen[$t]]);
                    $localMax = (int) db_val("SELECT COALESCE(MAX(" . self::q($info['pk'][0]) . "), 0) FROM " . self::q($t));
                    $stats['rows'] += self::fetchInto($t, $info, ['mode' => 'delta', 'pk_max' => min($localMax, (int) $remote['pk_max']), 'since' => $lastSince], false);
                    if ($localMax > (int) $remote['pk_max']) db_exec("DELETE FROM " . self::q($t) . " WHERE " . self::q($info['pk'][0]) . " > ?", [(int) $remote['pk_max']]);
                    $pkSeen[$t] = (int) $remote['pk_max'];
                    if (self::signatureOf($t, $info) === $remote['sig']) continue;
                }
                $stats['rows'] += self::fetchInto($t, $info, ['mode' => 'all'], true);
                $pkSeen[$t] = (int) $remote['pk_max'];
            } catch (Throwable $e) {
                $stats['errors'][] = $t . ': ' . mb_substr($e->getMessage(), 0, 160);
            }
        }
        db()->exec('SET FOREIGN_KEY_CHECKS=1');
        Replica::setState('pk_max', json_encode($pkSeen));
        if ($stats['rows'] > 0) { Cache::clear(); unset($GLOBALS['settings_runtime_cache']); }
        if (time() - $start < $budget) self::pullFiles($stats, $budget - (time() - $start));
        return $stats;
    }

    private static function fetchInto(string $t, array $info, array $p, bool $replaceAll): int {
        $n = 0; $after = 0; $offset = 0;
        $cols = $info['cols'];
        $sql = 'REPLACE INTO ' . self::q($t) . ' (' . implode(',', array_map([self::class, 'q'], $cols)) . ') VALUES ';
        db()->beginTransaction();
        try {
            if ($replaceAll) db()->exec('DELETE FROM ' . self::q($t));
            while (true) {
                $r = self::callPrimary('rows', ['table' => $t] + $p + ['after' => $after, 'offset' => $offset]);
                if (empty($r['ok'])) throw new RuntimeException($r['error'] ?? 'gagal ambil baris');
                $rows = $r['rows'];
                if (!$rows) break;
                $vals = []; $ph = [];
                foreach ($rows as $row) {
                    $row = self::decodeRow($row);
                    $ph[] = '(' . implode(',', array_fill(0, count($cols), '?')) . ')';
                    foreach ($cols as $c) $vals[] = $row[$c] ?? null;
                }
                $st = db()->prepare($sql . implode(',', $ph)); $st->execute($vals); $st->closeCursor();
                $n += count($rows);
                if ($info['pk_int']) $after = (int) end($rows)[$info['pk'][0]]; else $offset += count($rows);
                if (count($rows) < self::CHUNK) break;
            }
            db()->commit();
        } catch (Throwable $e) {
            if (db()->inTransaction()) db()->rollBack();
            throw $e;
        }
        return $n;
    }

    private static function pullFiles(array &$stats, int $budget): void {
        $start = time();
        $m = self::callPrimary('files', [], 120);
        if (empty($m['ok'])) { $stats['errors'][] = 'Daftar file gagal: ' . ($m['error'] ?? ''); return; }
        $remote = $m['files'];
        $local = self::fileManifest();
        foreach ($remote as $rel => [$size, $mtime]) {
            if (time() - $start > $budget) { $stats['errors'][] = 'Sebagian file dilanjutkan sinkron berikutnya.'; return; }
            if (isset($local[$rel]) && $local[$rel][0] === $size && $local[$rel][1] === $mtime) continue;
            $dest = self::safePath($rel);
            if (!$dest) continue;
            $r = self::download($rel);
            if ($r === null) { $stats['errors'][] = 'File gagal: ' . $rel; continue; }
            if (!is_dir(dirname($dest))) @mkdir(dirname($dest), 0755, true);
            $tmp = $dest . '.rp-tmp';
            if (@file_put_contents($tmp, $r) === false || !@rename($tmp, $dest)) { @unlink($tmp); $stats['errors'][] = 'Tulis gagal: ' . $rel; continue; }
            @touch($dest, (int) $mtime);
            $stats['files']++;
        }
        if (count($remote) > 50) {
            foreach (array_diff_key($local, $remote) as $rel => $_) {
                $p = self::safePath($rel);
                if ($p && @unlink($p)) $stats['deleted_files']++;
            }
        }
    }

    private static function download(string $rel): ?string {
        [$url, $ip] = Replica::peer();
        $r = Replica::call($url, 'file', ['path' => $rel], $ip, 300, true);
        return !empty($r['ok']) ? (string) $r['body'] : null;
    }

    /* ---------- Sisi VPS: salin balik setelah gangguan ---------- */
    public static function pushBack(int $since): array {
        @set_time_limit(0);
        $sinceDt = date('Y-m-d H:i:s', $since - 300);
        $stats = ['tables' => 0, 'rows' => 0, 'inserted' => 0, 'updated' => 0, 'conflicts' => 0, 'files' => 0, 'errors' => [], 'skipped' => []];
        foreach (self::tables() as $t) {
            if (in_array($t, Replica::NOISY, true)) continue;
            $i = self::info($t);
            if (!$i['pk'] || (!$i['updated'] && !$i['created'])) continue;
            $cond = $i['updated'] && $i['created'] ? '(updated_at >= ? OR created_at >= ?)' : ($i['updated'] ? 'updated_at >= ?' : 'created_at >= ?');
            $params = $i['updated'] && $i['created'] ? [$sinceDt, $sinceDt] : [$sinceDt];
            $cols = implode(',', array_map([self::class, 'q'], $i['cols']));
            $offset = 0;
            while (true) {
                $rows = db_all("SELECT $cols FROM " . self::q($t) . " WHERE $cond LIMIT 300 OFFSET $offset", $params);
                if (!$rows) break;
                $r = self::callPrimary('push', ['table' => $t, 'since' => $sinceDt, 'rows' => array_map([self::class, 'encodeRow'], $rows)], 120);
                if (empty($r['ok'])) { $stats['errors'][] = $t . ': ' . ($r['error'] ?? 'gagal'); break; }
                if ((int) $r['accepted'] + (int) ($r['failed'] ?? 0) !== count($rows)) $stats['errors'][] = $t . ': verifikasi jumlah tidak cocok';
                foreach (array_slice((array) ($r['errors'] ?? []), 0, 3) as $er) $stats['skipped'][] = $er;
                foreach (['inserted', 'updated', 'conflicts'] as $k) $stats[$k] += (int) ($r[$k] ?? 0);
                $stats['rows'] += count($rows);
                $offset += count($rows);
                if (count($rows) < 300) break;
            }
            if ($offset) $stats['tables']++;
        }
        [$url, $ip] = Replica::peer();
        foreach (self::fileManifest() as $rel => [$size, $mtime]) {
            if ($mtime < $since - 300 || !(str_starts_with($rel, 'uploads/') || str_starts_with($rel, 'storage/letters/'))) continue;
            $body = @file_get_contents(BASE_PATH . '/' . $rel);
            if ($body === false) continue;
            $r = Replica::call($url, 'push_file', [], $ip, 300, false, json_encode(['path' => $rel, 'mtime' => $mtime, 'data' => base64_encode($body)]));
            if (!empty($r['ok'])) $stats['files']++; else $stats['errors'][] = 'File ' . $rel . ': ' . ($r['error'] ?? 'gagal');
        }
        return $stats;
    }

    /** Sisi UTAMA: terima baris dari VPS. Data terbaru menang; bentrokan nyata dicatat. */
    public static function acceptPush(string $t, string $since, array $rows): array {
        if (!self::syncedTable($t) || !in_array($t, self::tables(), true)) return ['ok' => false, 'error' => 'Tabel tidak dikenal'];
        $i = self::info($t);
        $out = ['ok' => true, 'accepted' => 0, 'inserted' => 0, 'updated' => 0, 'unchanged' => 0, 'conflicts' => 0, 'failed' => 0, 'errors' => []];
        $pkWhere = implode(' AND ', array_map(fn($c) => self::q($c) . ' = ?', $i['pk']));
        Replica::ensureSchema();
        db()->exec('SET FOREIGN_KEY_CHECKS=0');
        db()->beginTransaction();
        foreach ($rows as $row) {
            $row = array_intersect_key(self::decodeRow((array) $row), array_flip($i['cols']));
            $pkVals = array_map(fn($c) => $row[$c] ?? null, $i['pk']);
            $label = "$t #" . implode('/', array_map('strval', $pkVals));
            try {
                $cur = db_row("SELECT * FROM " . self::q($t) . " WHERE $pkWhere", $pkVals);
                if (!$cur) {
                    $cols = array_keys($row);
                    $upd = array_values(array_diff($cols, $i['pk']));
                    $sql = 'INSERT INTO ' . self::q($t) . ' (' . implode(',', array_map([self::class, 'q'], $cols)) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')';
                    try {
                        db_exec($sql, array_values($row));
                        $out['inserted']++;
                    } catch (PDOException $e) {
                        if ((int) ($e->errorInfo[1] ?? 0) !== 1062 || !$upd) throw $e;
                        db_exec($sql . ' ON DUPLICATE KEY UPDATE ' . implode(',', array_map(fn($c) => self::q($c) . '=VALUES(' . self::q($c) . ')', $upd)), array_values($row));
                        $out['updated']++; $out['conflicts']++;
                        Replica::event('conflict', 'warn', "Bentrok kunci unik $label: data VPS menimpa baris utama yang sama (mis. slug/tiket/kunci pengaturan).");
                    }
                } else {
                    $same = true;
                    foreach ($row as $c => $v) if ((string) ($cur[$c] ?? '') !== (string) ($v ?? '') || (($cur[$c] ?? null) === null) !== ($v === null)) { $same = false; break; }
                    if ($same) { $out['unchanged']++; $out['accepted']++; continue; }
                    $incomingNewer = !$i['updated'] || (string) ($row['updated_at'] ?? '') >= (string) ($cur['updated_at'] ?? '');
                    if ($i['updated'] && $cur['updated_at'] !== null && (string) $cur['updated_at'] >= $since && (string) $cur['updated_at'] !== (string) ($row['updated_at'] ?? '')) {
                        $out['conflicts']++;
                        Replica::event('conflict', 'warn', "Bentrok $label: " . ($incomingNewer ? 'data VPS lebih baru dipakai' : 'data utama lebih baru dipertahankan'));
                    }
                    if ($incomingNewer) {
                        $set = $row; foreach ($i['pk'] as $c) unset($set[$c]);
                        if ($set) db_update($t, $set, $pkWhere, $pkVals);
                        $out['updated']++;
                    } else $out['unchanged']++;
                }
                $out['accepted']++;
            } catch (Throwable $e) {
                $out['failed']++;
                $out['errors'][] = $label . ': ' . mb_substr($e->getMessage(), 0, 160);
                Replica::event('conflict', 'error', "Gagal menyalin $label: " . mb_substr($e->getMessage(), 0, 200));
            }
        }
        if (db()->inTransaction()) db()->commit();
        db()->exec('SET FOREIGN_KEY_CHECKS=1');
        if ($out['inserted'] + $out['updated'] > 0) { Cache::clear(); unset($GLOBALS['settings_runtime_cache']); }
        return $out;
    }

    /** Naikkan AUTO_INCREMENT di VPS saat failover agar ID baru tidak bentrok dengan data utama yang belum tersinkron. */
    public static function bumpAutoIncrement(): void {
        foreach (self::tables() as $t) {
            $i = self::info($t);
            if (!$i['pk_int']) continue;
            $max = (int) db_val("SELECT COALESCE(MAX(" . self::q($i['pk'][0]) . "), 0) FROM " . self::q($t));
            try { db()->exec('ALTER TABLE ' . self::q($t) . ' AUTO_INCREMENT = ' . ($max + 100000)); } catch (Throwable $e) {}
        }
    }
}
