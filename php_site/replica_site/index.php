<?php
declare(strict_types=1);

if (PHP_VERSION_ID < 80000) {
    http_response_code(500);
    exit('Website memerlukan PHP 8.0 atau lebih baru. Ubah versi PHP melalui panel hosting.');
}

define('BASE_PATH', __DIR__);

$config = require BASE_PATH . '/config/config.php';
$GLOBALS['app_config'] = $config;

date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');

if (($config['debug'] ?? false)) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
}

ini_set('log_errors', '1');
if ((string) ini_get('error_log') === '') {
    @is_dir(BASE_PATH . '/storage/logs') || @mkdir(BASE_PATH . '/storage/logs', 0750, true);
    ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
}

require BASE_PATH . '/core/Cache.php';
require BASE_PATH . '/core/Helpers.php';

/**
 * Folder sesi bawaan hosting lama (mis. /var/cpanel/php/sessions/ea-php83) sering tidak ada
 * setelah pindah hosting -> sesi tidak tersimpan -> token CSRF login selalu "kedaluwarsa".
 * Bila folder sesi tidak bisa ditulis, pakai storage/sessions milik aplikasi.
 */
(static function (): void {
    $path = (string) ini_get('session.save_path');
    $dir = $path === '' ? sys_get_temp_dir() : preg_replace('/^\d+;(?:\d+;)?/', '', $path);
    if (ini_get('session.save_handler') === 'files' && ($dir === '' || !is_dir($dir) || !is_writable($dir))) {
        $own = BASE_PATH . '/storage/sessions';
        if (!is_dir($own)) @mkdir($own, 0700, true);
        if (!is_file($own . '/.htaccess')) @file_put_contents($own . '/.htaccess', "Require all denied\nDeny from all\n");
        if (is_dir($own) && is_writable($own)) ini_set('session.save_path', $own);
    }
    $lifetime = max(1440, (int) cfg('session_timeout', 3600) + 600);
    if ((int) ini_get('session.gc_maxlifetime') < $lifetime) ini_set('session.gc_maxlifetime', (string) $lifetime);
})();

$isHttps = request_is_https();
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
session_name('DESA_SESSION');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $isHttps,
]);
session_start();

$isAdminPath = (bool) preg_match('#^' . preg_quote(rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/'), '#') . '/admin(?:/|$)#', (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH));
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: geolocation=(self), camera=(self), microphone=()');
    header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'");
    if ($isHttps) header('Strict-Transport-Security: max-age=31536000');
    if ($isAdminPath) {
        // Halaman admin (termasuk form login ber-token) tidak boleh di-cache server/CDN/browser.
        header('Cache-Control: no-store, no-cache, must-revalidate, private');
        header('Pragma: no-cache');
        header('X-LiteSpeed-Cache-Control: no-cache');
        header('X-Robots-Tag: noindex, nofollow');
    }
}

require BASE_PATH . '/core/Security.php';
require BASE_PATH . '/core/Auth.php';
require BASE_PATH . '/core/Upload.php';
require BASE_PATH . '/core/Controller.php';
require BASE_PATH . '/core/App.php';

spl_autoload_register(function ($class) {
    if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $class)) return;
    foreach (['/controllers/admin/', '/controllers/', '/core/'] as $dir) {
        $file = BASE_PATH . $dir . $class . '.php';
        if (is_file($file)) { require $file; return; }
    }
});

(new App())->run();
