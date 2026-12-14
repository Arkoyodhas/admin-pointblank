<?php
/**
 * Cron Pusat Komando: cek server, deteksi serangan, kirim peringatan & ringkasan harian WhatsApp.
 * cPanel > Cron Jobs (tiap 5 menit):  php /home/USERNAME/public_html/tools/cron-komando.php
 */
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('BASE_PATH', dirname(__DIR__));
$config = require BASE_PATH . '/config/config.php';
$GLOBALS['app_config'] = $config;
date_default_timezone_set($config['timezone'] ?? 'Asia/Jakarta');
$_SESSION = [];
$_SERVER['REQUEST_URI'] = '/cron';

require BASE_PATH . '/core/Cache.php';
require BASE_PATH . '/core/Helpers.php';
require BASE_PATH . '/core/Security.php';
require BASE_PATH . '/core/Auth.php';
spl_autoload_register(function ($class) {
    if (!preg_match('/^[A-Za-z0-9_]+$/', (string) $class)) return;
    foreach (['/controllers/admin/', '/controllers/', '/core/'] as $dir) {
        $file = BASE_PATH . $dir . $class . '.php';
        if (is_file($file)) { require $file; return; }
    }
});

$force = in_array('--force', $argv ?? [], true);
try {
    $r = CommandCenter::runCycle($force);
    echo date('Y-m-d H:i:s') . ' ' . json_encode($r, JSON_UNESCAPED_UNICODE) . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, 'Pusat Komando cron gagal: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
