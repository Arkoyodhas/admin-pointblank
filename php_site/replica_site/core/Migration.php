<?php
/** Paket migrasi hosting: kode + uploads + dump SQL siap impor phpMyAdmin dalam satu .zip. */
class Migration {
    const PART = 250 * 1024 * 1024;
    const SKIP = ['storage/cache', 'storage/backups', 'storage/migrasi', 'storage/updates', 'storage/sessions', 'uploads/cache', 'uploads/tmp', '.git', '.ruff_cache'];
    /** Baris dibaca per bagian agar MySQL tidak mengirim seluruh tabel sekaligus. */
    const CHUNK_ROWS = 500;
    /** Batas ukuran satu pernyataan INSERT agar aman di max_allowed_packet hosting tujuan (umumnya 1–16 MB). */
    const MAX_INSERT_BYTES = 900000;
    /** File yang sudah terkompresi disimpan tanpa kompresi ulang (zip jauh lebih cepat). */
    const STORE_EXT = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'mp4', 'webm', 'mov', 'mp3', 'wav', 'ogg', 'm4a', 'zip', 'gz', 'apk', 'woff', 'woff2', 'pdf', 'docx', 'xlsx'];

    public static function dir(): string {
        $d = BASE_PATH . '/storage/migrasi';
        if (!is_dir($d)) @mkdir($d, 0750, true);
        if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\nDeny from all\n");
        return $d;
    }

    public static function list(): array {
        $out = [];
        foreach (glob(self::dir() . '/migrasi-*.zip') ?: [] as $f) $out[] = ['name' => basename($f), 'size' => filesize($f), 'time' => filemtime($f)];
        usort($out, fn($a, $b) => $b['time'] <=> $a['time']);
        return $out;
    }

    public static function file(string $name): ?string {
        $name = basename($name);
        if (!preg_match('/^migrasi-\d{8}-\d{6}\.zip$/', $name)) return null;
        $p = self::dir() . '/' . $name;
        return is_file($p) ? $p : null;
    }

    /** Perpanjang batas waktu idle koneksi selama proses panjang (hosting sering memakai wait_timeout 30–60 detik). */
    public static function longSession(): PDO {
        $pdo = db_ping();
        try { $pdo->exec('SET SESSION wait_timeout = 28800, SESSION net_read_timeout = 600, SESSION net_write_timeout = 600'); }
        catch (Throwable $e) { error_log('Migrasi wait_timeout: ' . $e->getMessage()); }
        return $pdo;
    }

    /** Kueri metadata dengan sambung ulang otomatis. */
    private static function meta(string $sql, int $mode = PDO::FETCH_NUM): array {
        try { return db()->query($sql)->fetchAll($mode); }
        catch (PDOException $e) {
            if (!db_is_gone_away($e)) throw $e;
            return self::longSession()->query($sql)->fetchAll($mode);
        }
    }

    /** Kolom kunci tunggal numerik untuk membaca per bagian (keyset); null bila tidak ada. */
    private static function chunkKey(string $q): ?string {
        $keys = array_values(array_filter(self::meta("SHOW KEYS FROM $q WHERE Key_name = 'PRIMARY'", PDO::FETCH_ASSOC)));
        if (count($keys) !== 1) return null;
        $col = (string) $keys[0]['Column_name'];
        foreach (self::meta("SHOW COLUMNS FROM $q", PDO::FETCH_ASSOC) as $c) {
            if ($c['Field'] === $col && preg_match('/int/i', (string) $c['Type'])) return $col;
        }
        return null;
    }

    /** Ambil satu bagian baris; ulangi sekali bila koneksi terputus. */
    private static function fetchChunk(string $sql, array $params): array {
        try { $st = db()->prepare($sql); $st->execute($params); }
        catch (PDOException $e) {
            if (!db_is_gone_away($e)) throw $e;
            $st = self::longSession()->prepare($sql); $st->execute($params);
        }
        $rows = $st->fetchAll(PDO::FETCH_NUM);
        $st->closeCursor();
        return $rows;
    }

    /** Dump SQL standar (struktur, data, view, trigger) tanpa nama database. */
    public static function dump($fh): void {
        $pdo = self::longSession();
        $w = static function (string $s) use ($fh): void {
            if (fwrite($fh, $s) === false) throw new RuntimeException('Gagal menulis file dump. Ruang disk hosting mungkin penuh.');
        };
        $w("-- Dump database " . setting('village_name') . " " . date('c') . "\n-- Impor lewat phpMyAdmin: pilih database tujuan, tab Import, pilih file ini.\n\nSET NAMES utf8mb4;\nSET FOREIGN_KEY_CHECKS=0;\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nSET time_zone='" . date('P') . "';\n\n");
        $tables = self::meta('SHOW FULL TABLES');
        foreach ($tables as [$t, $type]) {
            if ($type !== 'BASE TABLE') continue;
            $q = '`' . str_replace('`', '``', $t) . '`';
            $w("DROP TABLE IF EXISTS $q;\n" . self::meta("SHOW CREATE TABLE $q")[0][1] . ";\n\n");
            $cols = [];
            foreach (self::meta("SHOW COLUMNS FROM $q", PDO::FETCH_ASSOC) as $c) {
                if (stripos((string) $c['Extra'], 'GENERATED') === false) $cols[] = '`' . str_replace('`', '``', $c['Field']) . '`';
            }
            if (!$cols) continue;
            $list = implode(',', $cols);
            $key = self::chunkKey($q);
            $keyIdx = $key !== null ? array_search('`' . str_replace('`', '``', $key) . '`', $cols, true) : false;
            $batch = []; $bytes = 0;
            $flush = static function () use (&$batch, &$bytes, $w, $q, $list): void {
                if ($batch) $w("INSERT INTO $q ($list) VALUES\n" . implode(",\n", $batch) . ";\n");
                $batch = []; $bytes = 0;
            };
            $last = null; $offset = 0;
            while (true) {
                if ($keyIdx !== false) {
                    $kq = '`' . str_replace('`', '``', $key) . '`';
                    $rows = $last === null
                        ? self::fetchChunk("SELECT $list FROM $q ORDER BY $kq LIMIT " . self::CHUNK_ROWS, [])
                        : self::fetchChunk("SELECT $list FROM $q WHERE $kq > ? ORDER BY $kq LIMIT " . self::CHUNK_ROWS, [$last]);
                } else {
                    $rows = self::fetchChunk("SELECT $list FROM $q LIMIT " . self::CHUNK_ROWS . " OFFSET " . $offset, []);
                    $offset += self::CHUNK_ROWS;
                }
                if (!$rows) break;
                foreach ($rows as $row) {
                    $tuple = '(' . implode(',', array_map(fn($v) => $v === null ? 'NULL' : db()->quote((string) $v), $row)) . ')';
                    if ($batch && ($bytes + strlen($tuple) > self::MAX_INSERT_BYTES || count($batch) >= 200)) $flush();
                    $batch[] = $tuple; $bytes += strlen($tuple) + 2;
                }
                if ($keyIdx !== false) $last = $rows[count($rows) - 1][$keyIdx];
                if (count($rows) < self::CHUNK_ROWS) break;
            }
            $flush();
            $w("\n");
        }
        foreach ($tables as [$t, $type]) {
            if ($type !== 'VIEW') continue;
            $q = '`' . str_replace('`', '``', $t) . '`';
            $sql = preg_replace('/DEFINER=`[^`]*`@`[^`]*`\s*/', '', (string) self::meta("SHOW CREATE VIEW $q")[0][1]);
            $w("DROP VIEW IF EXISTS $q;\n$sql;\n\n");
        }
        $trg = self::meta('SHOW TRIGGERS', PDO::FETCH_ASSOC);
        if ($trg) {
            $w("DELIMITER $$\n");
            foreach ($trg as $tr) {
                $n = '`' . str_replace('`', '``', $tr['Trigger']) . '`';
                $w("DROP TRIGGER IF EXISTS $n$$\nCREATE TRIGGER $n {$tr['Timing']} {$tr['Event']} ON `{$tr['Table']}` FOR EACH ROW {$tr['Statement']}$$\n");
            }
            $w("DELIMITER ;\n\n");
        }
        $w("SET FOREIGN_KEY_CHECKS=1;\n");
    }

    public static function build(): string {
        if (!class_exists('ZipArchive')) throw new RuntimeException('Ekstensi PHP zip belum aktif di hosting.');
        @set_time_limit(0);
        @ignore_user_abort(true);
        @ini_set('memory_limit', '512M');
        if (function_exists('session_write_close')) session_write_close();
        $name = 'migrasi-' . date('Ymd-His') . '.zip';
        $path = self::dir() . '/' . $name;
        $sqlTmp = self::dir() . '/.dump-' . bin2hex(random_bytes(4)) . '.sql';
        try {
            $fh = fopen($sqlTmp, 'wb');
            if (!$fh) throw new RuntimeException('Folder storage/migrasi tidak bisa ditulis.');
            try { self::dump($fh); } finally { fclose($fh); }
            $zip = new ZipArchive();
            if ($zip->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) throw new RuntimeException('Tidak bisa membuat file zip.');
            $root = realpath(BASE_PATH);
            $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
            $canStore = method_exists($zip, 'setCompressionName');
            foreach ($it as $f) {
                if (!$f->isFile()) continue;
                $rel = str_replace('\\', '/', substr($f->getPathname(), strlen($root) + 1));
                if ($rel === 'config/config.php' || $rel === 'error_log' || str_ends_with($rel, '/error_log')) continue;
                foreach (self::SKIP as $s) if ($rel === $s || str_starts_with($rel, $s . '/')) continue 2;
                $entry = 'website/' . $rel;
                $zip->addFile($f->getPathname(), $entry);
                if ($canStore && in_array(strtolower(pathinfo($rel, PATHINFO_EXTENSION)), self::STORE_EXT, true)) $zip->setCompressionName($entry, ZipArchive::CM_STORE);
            }
            foreach (['storage/cache', 'storage/backups', 'storage/migrasi', 'storage/sessions', 'uploads/cache', 'uploads/tmp'] as $d) $zip->addEmptyDir('website/' . $d);
            $zip->addFile($sqlTmp, 'database.sql');
            $zip->addFromString('website/config/config.php', self::configExample());
            $zip->addFromString('PANDUAN-PINDAH-HOSTING.txt', self::guide());
            if (!$zip->close()) throw new RuntimeException('Gagal menyelesaikan file zip (ruang disk hosting mungkin penuh).');
        } catch (Throwable $e) {
            @unlink($path);
            throw new RuntimeException(self::friendlyError($e), 0, $e);
        } finally {
            @unlink($sqlTmp);
            @session_start();
        }
        // Proses zip bisa memakan waktu lama: koneksi MySQL mungkin sudah diputus server.
        db_ping();
        foreach (array_slice(self::list(), 5) as $old) @unlink(self::dir() . '/' . $old['name']);
        return $name;
    }

    /** Terjemahkan error teknis ke pesan yang jelas untuk admin. */
    public static function friendlyError(Throwable $e): string {
        $msg = $e->getMessage();
        if (db_is_gone_away($e)) {
            return 'Koneksi ke database terputus saat membaca data (MySQL server has gone away). Sistem sudah mencoba menyambung ulang otomatis namun tetap gagal. '
                . 'Penyebab umum: batas max_allowed_packet / wait_timeout hosting terlalu kecil atau server database sedang sibuk. Coba lagi beberapa menit lagi.';
        }
        if (stripos($msg, 'Allowed memory') !== false) return 'Memori PHP tidak cukup. Naikkan memory_limit di MultiPHP INI Editor lalu coba lagi.';
        return $msg;
    }

    private static function configExample(): string {
        $c = $GLOBALS['app_config'] ?? [];
        foreach (['db_host' => 'localhost', 'db_name' => 'NAMA_DATABASE', 'db_user' => 'USER_DATABASE', 'db_pass' => 'PASSWORD_DATABASE', 'base_url' => ''] as $k => $v) $c[$k] = $v;
        return "<?php\n// Isi 4 baris db_* sesuai database di hosting baru. base_url boleh dikosongkan (otomatis).\nreturn " . var_export($c, true) . ";\n";
    }

    private static function guide(): string {
        return "PANDUAN PINDAH HOSTING - " . setting('village_name') . "\nDibuat: " . date('d/m/Y H:i') . "\n\n"
            . "1. Di cPanel hosting baru, buat database MySQL + user, lalu beri user itu semua hak (All Privileges).\n"
            . "2. Unggah isi folder 'website' ke public_html (File Manager > Upload > Extract).\n"
            . "3. Buka phpMyAdmin, pilih database baru, tab Import, pilih file database.sql, klik Import.\n"
            . "4. Edit public_html/config/config.php: isi db_host, db_name, db_user, db_pass sesuai langkah 1.\n"
            . "5. Buka alamat website. Jika domain berubah, login admin lalu cek Pengaturan > Umum.\n"
            . "6. Di cPanel > Cron Jobs tambahkan (tiap 5 menit): php " . "/home/USERNAME/public_html/tools/cron-komando.php\n\n"
            . "Catatan: password database lama sengaja tidak disertakan. Pastikan PHP 8.0+ dan ekstensi pdo_mysql, gd, zip, curl aktif.\n"
            . "Bila login admin menampilkan 'Sesi kedaluwarsa', pastikan folder storage/ dapat ditulis (755/775).\n";
    }
}
