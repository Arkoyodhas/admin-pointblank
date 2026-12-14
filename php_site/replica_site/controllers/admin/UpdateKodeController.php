<?php

/** Super Admin: unggah ZIP/file kode program lalu ekstrak & timpa otomatis (seperti File Manager cPanel). */
class UpdateKodeController extends Controller {

    public array $actions = ['index', 'upload'];

    /** Path yang tidak pernah ditimpa agar data & konfigurasi server tetap aman. */
    private const PROTECTED_PATHS = ['config/config.php', 'uploads', 'storage', '.git', 'error_log', '.user.ini', 'php.ini'];
    private const MAX_ENTRIES = 30000;
    private const MAX_TOTAL_BYTES = 838860800; // 800 MB setelah diekstrak
    private const HISTORY_KEEP = 30;

    public function __construct() { Auth::requireSuperAdmin(); }

    private function workDir(): string {
        $d = BASE_PATH . '/storage/updates';
        if (!is_dir($d)) @mkdir($d, 0750, true);
        if (!is_file($d . '/.htaccess')) @file_put_contents($d . '/.htaccess', "Require all denied\nDeny from all\n");
        if (!is_file($d . '/index.html')) @file_put_contents($d . '/index.html', '');
        return $d;
    }

    private function history(): array {
        $file = $this->workDir() . '/history.json';
        $data = is_file($file) ? json_decode((string) @file_get_contents($file), true) : [];
        return is_array($data) ? $data : [];
    }

    private function addHistory(array $item): void {
        $list = $this->history();
        array_unshift($list, $item);
        @file_put_contents($this->workDir() . '/history.json', json_encode(array_slice($list, 0, self::HISTORY_KEEP), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT), LOCK_EX);
    }

    private static function iniBytes(string $key): int {
        $v = trim((string) ini_get($key));
        if ($v === '') return 0;
        $n = (int) $v;
        switch (strtolower(substr($v, -1))) {
            case 'g': $n *= 1024;
            case 'm': $n *= 1024;
            case 'k': $n *= 1024;
        }
        return $n;
    }

    public function index(): void {
        $limit = min(array_filter([self::iniBytes('upload_max_filesize'), self::iniBytes('post_max_size')]) ?: [0]);
        $this->adminView('update_kode', [
            'pageTitle' => 'Update Kode Program',
            'history' => $this->history(),
            'zipReady' => class_exists('ZipArchive'),
            'uploadLimit' => $limit,
            'protectedPaths' => self::PROTECTED_PATHS,
        ]);
    }

    /** Normalisasi path relatif; null bila tidak aman (path traversal, absolut, karakter aneh). */
    private static function cleanRelative(string $path): ?string {
        $path = str_replace('\\', '/', $path);
        if (str_contains($path, "\0") || preg_match('#^[a-zA-Z]:#', $path) || str_starts_with($path, '/')) return null;
        $parts = [];
        foreach (explode('/', $path) as $p) {
            if ($p === '' || $p === '.') continue;
            if ($p === '..') return null;
            if (preg_match('/[\x00-\x1f<>:"|?*]/', $p)) return null;
            $parts[] = $p;
        }
        return implode('/', $parts);
    }

    private static function isProtected(string $rel): bool {
        foreach (self::PROTECTED_PATHS as $p) {
            if ($rel === $p || str_starts_with($rel, $p . '/')) return true;
        }
        return str_starts_with(basename($rel), '.env');
    }

    private static function phpSyntaxError(string $code): ?string {
        try {
            token_get_all($code, TOKEN_PARSE);
            return null;
        } catch (ParseError $e) {
            return $e->getMessage() . ' (baris ' . $e->getLine() . ')';
        }
    }

    public function upload(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/update-kode');
        verify_csrf();
        $u = Auth::user();
        if (!Security::rateLimitPersistent('update-kode', 10, 600, (string) ($u['id'] ?? ''))) {
            flash('danger', 'Terlalu banyak percobaan update. Tunggu beberapa menit.');
            redirect('admin/update-kode');
        }
        if (!password_verify((string) ($_POST['password'] ?? ''), (string) ($u['password'] ?? ''))) {
            flash('danger', 'Password Anda salah. Update dibatalkan.');
            redirect('admin/update-kode');
        }

        $file = $_FILES['paket'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file((string) $file['tmp_name'])) {
            $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
            $msg = in_array($err, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)
                ? 'Ukuran file melebihi batas upload server.'
                : 'Pilih file ZIP atau file kode yang akan diunggah.';
            flash('danger', $msg);
            redirect('admin/update-kode');
        }

        $target = self::cleanRelative(trim((string) ($_POST['target'] ?? '')));
        if ($target === null) {
            flash('danger', 'Folder tujuan tidak valid. Gunakan path relatif, contoh: views/admin');
            redirect('admin/update-kode');
        }
        $origName = basename(str_replace('\\', '/', (string) $file['name']));
        $isZip = strtolower(pathinfo($origName, PATHINFO_EXTENSION)) === 'zip' && !isset($_POST['zip_as_file']);
        $stripRoot = isset($_POST['strip_root']);

        @set_time_limit(600);
        $flag = Maintenance::flagFile();
        $flagCreated = false;
        if (!is_file($flag)) $flagCreated = (bool) @file_put_contents($flag, 'update-kode ' . date('c'));

        try {
            $result = $isZip
                ? $this->applyZip((string) $file['tmp_name'], $target, $stripRoot)
                : $this->applySingle((string) $file['tmp_name'], $origName, $target);
        } catch (Throwable $e) {
            error_log('Update kode gagal: ' . $e->getMessage());
            $result = ['ok' => false, 'error' => $e->getMessage(), 'written' => 0, 'new' => 0, 'skipped' => [], 'files' => []];
        } finally {
            if ($flagCreated) @unlink($flag);
        }

        if ($result['ok']) {
            if (function_exists('opcache_reset')) @opcache_reset();
            try { set_setting('asset_version', (string) time()); } catch (Throwable $e) {}
            Cache::bumpVersion('public');
        }

        $this->addHistory([
            'time' => date('Y-m-d H:i:s'),
            'user' => (string) ($u['name'] ?? ''),
            'file' => mb_substr($origName, 0, 150),
            'target' => $target === '' ? '/' : $target,
            'ok' => $result['ok'],
            'written' => $result['written'],
            'new' => $result['new'],
            'skipped' => count($result['skipped']),
            'error' => $result['ok'] ? '' : mb_substr((string) $result['error'], 0, 500),
        ]);
        log_activity('edit', 'sistem', 'Update kode ' . $origName . ' → ' . ($target ?: '/') . ': ' . ($result['ok'] ? $result['written'] . ' file ditulis' : 'GAGAL - ' . $result['error']));

        if ($result['ok']) {
            $msg = 'Update berhasil. <b>' . (int) $result['written'] . '</b> file diperbarui (' . (int) $result['new'] . ' file baru).';
            if ($result['skipped']) $msg .= ' ' . count($result['skipped']) . ' file dilewati karena dilindungi: ' . e(implode(', ', array_slice($result['skipped'], 0, 8))) . (count($result['skipped']) > 8 ? ', …' : '');
            flash('success', $msg);
            $_SESSION['update_kode_files'] = array_slice($result['files'], 0, 300);
        } else {
            flash('danger', 'Update dibatalkan, tidak ada file yang diubah. ' . e((string) $result['error']));
        }
        redirect('admin/update-kode');
    }

    /** Validasi seluruh isi ZIP dulu (aman & sintaks PHP benar), baru tulis. */
    private function applyZip(string $zipPath, string $target, bool $stripRoot): array {
        if (!class_exists('ZipArchive')) throw new RuntimeException('Ekstensi PHP ZipArchive tidak aktif di server.');
        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) throw new RuntimeException('File ZIP rusak atau tidak bisa dibuka.');
        try {
            if ($zip->numFiles < 1) throw new RuntimeException('File ZIP kosong.');
            if ($zip->numFiles > self::MAX_ENTRIES) throw new RuntimeException('Isi ZIP terlalu banyak (maks. ' . self::MAX_ENTRIES . ' file).');

            $entries = [];
            $total = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $stat = $zip->statIndex($i);
                if (!$stat) continue;
                $name = (string) $stat['name'];
                if (str_ends_with($name, '/')) continue;
                if (str_starts_with($name, '__MACOSX/') || basename($name) === '.DS_Store' || basename($name) === 'Thumbs.db') continue;
                $opsys = 0; $attr = 0;
                if ($zip->getExternalAttributesIndex($i, $opsys, $attr) && $opsys === ZipArchive::OPSYS_UNIX && ((($attr >> 16) & 0170000) === 0120000)) {
                    throw new RuntimeException('ZIP berisi symlink (' . $name . ') yang tidak diizinkan.');
                }
                $rel = self::cleanRelative($name);
                if ($rel === null || $rel === '') throw new RuntimeException('Nama file tidak aman di dalam ZIP: ' . $name);
                $total += (int) $stat['size'];
                if ($total > self::MAX_TOTAL_BYTES) throw new RuntimeException('Total isi ZIP terlalu besar setelah diekstrak.');
                $entries[] = ['index' => $i, 'rel' => $rel];
            }
            if (!$entries) throw new RuntimeException('Tidak ada file di dalam ZIP.');

            if ($stripRoot) {
                $first = explode('/', $entries[0]['rel'])[0];
                // Folder induk hanya dibuang bila namanya bukan folder yang sudah ada di tujuan (mis. "kode/"), bukan "views/".
                $allSame = !is_dir(BASE_PATH . '/' . ($target !== '' ? $target . '/' : '') . $first);
                if ($allSame) foreach ($entries as $en) {
                    if (!str_contains($en['rel'], '/') || explode('/', $en['rel'])[0] !== $first) { $allSame = false; break; }
                }
                if ($allSame) foreach ($entries as &$en) { $en['rel'] = substr($en['rel'], strlen($first) + 1); } unset($en);
            }

            $errors = [];
            foreach ($entries as $en) {
                if (strtolower(pathinfo($en['rel'], PATHINFO_EXTENSION)) !== 'php') continue;
                $code = $zip->getFromIndex($en['index']);
                if ($code === false) { $errors[] = $en['rel'] . ': tidak bisa dibaca'; continue; }
                $err = self::phpSyntaxError($code);
                if ($err !== null) $errors[] = $en['rel'] . ': ' . $err;
                if (count($errors) >= 5) break;
            }
            if ($errors) throw new RuntimeException('Ditemukan kesalahan penulisan kode PHP sehingga website bisa rusak: ' . implode(' | ', $errors));

            $written = 0; $new = 0; $skipped = []; $files = [];
            foreach ($entries as $en) {
                $rel = ltrim(($target !== '' ? $target . '/' : '') . $en['rel'], '/');
                if (self::isProtected($rel)) { $skipped[] = $rel; continue; }
                $stream = $zip->getStream($zip->getNameIndex($en['index']));
                if (!$stream) throw new RuntimeException('Gagal membaca ' . $en['rel'] . ' dari ZIP.');
                $isNew = $this->writeFile($rel, $stream);
                fclose($stream);
                $written++; if ($isNew) $new++;
                $files[] = ($isNew ? '+ ' : '~ ') . $rel;
            }
            return ['ok' => true, 'error' => '', 'written' => $written, 'new' => $new, 'skipped' => $skipped, 'files' => $files];
        } finally {
            $zip->close();
        }
    }

    private function applySingle(string $tmp, string $origName, string $target): array {
        $rel = self::cleanRelative(($target !== '' ? $target . '/' : '') . $origName);
        if ($rel === null || $rel === '') throw new RuntimeException('Nama file tidak valid.');
        if (self::isProtected($rel)) throw new RuntimeException('File ' . $rel . ' dilindungi dan tidak boleh ditimpa dari sini.');
        if (strtolower(pathinfo($rel, PATHINFO_EXTENSION)) === 'php') {
            $err = self::phpSyntaxError((string) file_get_contents($tmp));
            if ($err !== null) throw new RuntimeException('Kode PHP berisi kesalahan: ' . $err);
        }
        $stream = fopen($tmp, 'rb');
        if (!$stream) throw new RuntimeException('File unggahan tidak bisa dibaca.');
        $isNew = $this->writeFile($rel, $stream);
        fclose($stream);
        return ['ok' => true, 'error' => '', 'written' => 1, 'new' => $isNew ? 1 : 0, 'skipped' => [], 'files' => [($isNew ? '+ ' : '~ ') . $rel]];
    }

    /** Tulis ke file sementara lalu rename agar file tidak pernah setengah jadi. Return true bila file baru. */
    private function writeFile(string $rel, $stream): bool {
        $dest = BASE_PATH . '/' . $rel;
        $dir = dirname($dest);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir)) throw new RuntimeException('Tidak bisa membuat folder ' . dirname($rel) . ' (periksa izin folder).');
        if (is_dir($dest)) throw new RuntimeException($rel . ' adalah folder, tidak bisa ditimpa dengan file.');
        $isNew = !is_file($dest);
        $tmp = $dir . '/.upd-' . bin2hex(random_bytes(6)) . '.tmp';
        $out = @fopen($tmp, 'wb');
        if (!$out) throw new RuntimeException('Tidak bisa menulis ' . $rel . ' (periksa izin folder).');
        stream_copy_to_stream($stream, $out);
        fclose($out);
        $perm = $isNew ? 0644 : (fileperms($dest) & 0777);
        if (!@rename($tmp, $dest)) {
            @unlink($tmp);
            throw new RuntimeException('Gagal mengganti ' . $rel . '.');
        }
        @chmod($dest, $perm ?: 0644);
        if (function_exists('opcache_invalidate') && str_ends_with($rel, '.php')) @opcache_invalidate($dest, true);
        return $isNew;
    }
}
