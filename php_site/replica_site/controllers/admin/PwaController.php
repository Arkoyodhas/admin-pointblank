<?php

class PwaController extends Controller {

    public array $actions = ['index', 'simpan'];
    public const SIZES = [48, 72, 96, 128, 144, 152, 167, 180, 192, 256, 384, 512];

    public function __construct() { Auth::requirePermission('kelola_konten'); }

    public function index(): void {
        $this->adminView('pwa_settings', ['pageTitle' => 'Pengaturan Aplikasi']);
    }

    public function simpan(): void {
        verify_csrf();
        set_setting('pwa_name', mb_substr(trim((string) ($_POST['pwa_name'] ?? '')), 0, 60));
        set_setting('pwa_short_name', mb_substr(trim((string) ($_POST['pwa_short_name'] ?? '')), 0, 14));
        set_setting('pwa_description', mb_substr(trim((string) ($_POST['pwa_description'] ?? '')), 0, 200));
        foreach (['pwa_theme_color', 'pwa_bg_color'] as $c) {
            $v = trim((string) ($_POST[$c] ?? ''));
            set_setting($c, preg_match('/^#[0-9a-f]{6}$/i', $v) ? strtolower($v) : '');
        }
        if (!empty($_FILES['pwa_icon']['tmp_name'])) {
            $msg = self::makeIcons($_FILES['pwa_icon']);
            flash($msg === null ? 'success' : 'danger', $msg ?? 'Ikon dibuat otomatis untuk Android, iPhone, Mac, dan Windows.');
        }
        $this->saveSplash();
        foreach (['apk' => ['apk'], 'windows' => ['msix', 'msixbundle', 'appx', 'zip']] as $kind => $exts) {
            if (isset($_POST["remove_app_{$kind}"]) && setting("app_file_{$kind}")) { Upload::delete(setting("app_file_{$kind}")); set_setting("app_file_{$kind}", ''); }
            if (empty($_FILES["app_{$kind}"]['tmp_name'])) continue;
            $f = $_FILES["app_{$kind}"];
            $ext = strtolower(pathinfo((string) $f['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, $exts, true) || (int) $f['error'] !== UPLOAD_ERR_OK) { flash('danger', 'File ' . strtoupper($kind) . ' harus berformat .' . implode(', .', $exts) . '.'); continue; }
            if ((int) $f['size'] > 150 * 1048576) { flash('danger', 'File aplikasi maksimal 150 MB.'); continue; }
            $dir = BASE_PATH . '/uploads/app'; if (!is_dir($dir)) @mkdir($dir, 0755, true);
            $name = $kind . '-' . date('Ymd-His') . '-' . bin2hex(random_bytes(3)) . '.' . $ext;
            if (!move_uploaded_file($f['tmp_name'], $dir . '/' . $name)) { flash('danger', 'File aplikasi gagal disimpan. Periksa izin folder uploads.'); continue; }
            Upload::delete(setting("app_file_{$kind}") ?: null);
            set_setting("app_file_{$kind}", 'app/' . $name);
        }
        $pkg = preg_replace('/[^a-zA-Z0-9._]/', '', (string) ($_POST['android_package'] ?? ''));
        $sha = strtoupper(preg_replace('/[^0-9A-Fa-f:]/', '', (string) ($_POST['android_sha256'] ?? '')));
        set_setting('android_package', $pkg);
        set_setting('android_sha256', $sha);
        self::writeAssetLinks($pkg, $sha);
        flash('success', 'Pengaturan aplikasi disimpan.');
        redirect('admin/pwa');
    }

    private function saveSplash(): void {
        $mode = (string) ($_POST['splash_mode'] ?? 'off');
        $mode = in_array($mode, ['off', 'app', 'all'], true) ? $mode : 'off';
        set_setting('splash_mode', $mode);
        set_setting('loader_enabled', $mode === 'off' ? '0' : '1');
        set_setting('splash_title', mb_substr(trim((string) ($_POST['splash_title'] ?? '')), 0, 60));
        set_setting('splash_hint', mb_substr(trim((string) ($_POST['splash_hint'] ?? '')), 0, 40));
        set_setting('splash_logo_size', (string) max(56, min(220, (int) ($_POST['splash_logo_size'] ?? 96))));
        $bg = trim((string) ($_POST['splash_bg'] ?? ''));
        set_setting('splash_bg', !isset($_POST['splash_bg_default']) && preg_match('/^#[0-9a-f]{6}$/i', $bg) ? strtolower($bg) : '');
        if (isset($_POST['remove_splash_logo']) && setting('splash_logo')) { Upload::delete(setting('splash_logo')); set_setting('splash_logo', ''); }
        if (!empty($_FILES['splash_logo']['tmp_name'])) {
            $res = Upload::image($_FILES['splash_logo'], 'pwa', 1024);
            if (!is_string($res)) { flash('danger', 'Logo layar pembuka: ' . ($res['error'] ?? 'gagal diunggah')); return; }
            Upload::delete(setting('splash_logo') ?: null);
            set_setting('splash_logo', $res);
        }
        if (isset($_POST['splash_as_icon']) && empty($_FILES['pwa_icon']['tmp_name'])) {
            $src = setting('splash_logo') ?: setting('logo');
            $path = $src ? BASE_PATH . '/uploads/' . ltrim($src, '/') : '';
            if ($path === '' || !is_file($path)) { flash('danger', 'Unggah logo layar pembuka terlebih dahulu.'); return; }
            $msg = self::makeIcons(['tmp_name' => $path]);
            flash($msg === null ? 'success' : 'danger', $msg ?? 'Logo layar pembuka juga dipakai sebagai ikon aplikasi.');
        }
    }

    private static function writeAssetLinks(string $pkg, string $sha): void {
        $dir = BASE_PATH . '/.well-known';
        $file = $dir . '/assetlinks.json';
        if ($pkg === '' || !preg_match('/^([0-9A-F]{2}:){31}[0-9A-F]{2}$/', $sha)) { if (is_file($file)) @unlink($file); return; }
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        @file_put_contents($file, json_encode([['relation' => ['delegate_permission/common.handle_all_urls'],
            'target' => ['namespace' => 'android_app', 'package_name' => $pkg, 'sha256_cert_fingerprints' => [$sha]]]], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
    }

    /** Membuat semua ukuran ikon PNG dari satu gambar. Mengembalikan pesan galat atau null. */
    private static function makeIcons(array $file): ?string {
        if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) return 'Hosting belum mendukung pengolahan gambar (GD).';
        $mime = function_exists('mime_content_type') ? (string) mime_content_type($file['tmp_name']) : '';
        $fn = ['image/png' => 'imagecreatefrompng', 'image/jpeg' => 'imagecreatefromjpeg', 'image/webp' => 'imagecreatefromwebp'][$mime] ?? null;
        if (!$fn || !function_exists($fn)) return 'Ikon harus berformat PNG, JPG, atau WEBP.';
        $src = @$fn($file['tmp_name']);
        if (!$src) return 'Gambar ikon rusak.';
        $w = imagesx($src); $h = imagesy($src); $s = min($w, $h);
        if ($s < 256) { imagedestroy($src); return 'Ikon terlalu kecil. Gunakan gambar persegi minimal 512 × 512 piksel.'; }
        $dir = BASE_PATH . '/uploads/pwa'; if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $bgHex = ltrim(setting('pwa_bg_color', '') ?: '#ffffff', '#');
        $draw = function (int $size, float $pad, bool $fill) use ($src, $w, $h, $s, $bgHex) {
            $im = imagecreatetruecolor($size, $size);
            imagealphablending($im, false); imagesavealpha($im, true);
            $bg = $fill ? imagecolorallocatealpha($im, hexdec(substr($bgHex, 0, 2)), hexdec(substr($bgHex, 2, 2)), hexdec(substr($bgHex, 4, 2)), 0) : imagecolorallocatealpha($im, 0, 0, 0, 127);
            imagefilledrectangle($im, 0, 0, $size, $size, $bg);
            imagealphablending($im, true);
            $inner = (int) round($size * (1 - 2 * $pad)); $off = (int) round(($size - $inner) / 2);
            imagecopyresampled($im, $src, $off, $off, (int) (($w - $s) / 2), (int) (($h - $s) / 2), $inner, $inner, $s, $s);
            return $im;
        };
        foreach (self::SIZES as $size) {
            $im = $draw($size, 0, $size === 180 || $size === 167 || $size === 152);
            imagepng($im, "$dir/icon-$size.png", 7); imagedestroy($im);
        }
        $im = $draw(512, 0.1, true); imagepng($im, "$dir/icon-maskable-512.png", 7); imagedestroy($im);
        imagedestroy($src);
        set_setting('pwa_icons_v', (string) time());
        set_setting('pwa_icon_192', 'pwa/icon-192.png');
        set_setting('pwa_icon_512', 'pwa/icon-512.png');
        return null;
    }
}
