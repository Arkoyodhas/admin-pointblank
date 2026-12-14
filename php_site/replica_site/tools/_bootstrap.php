<?php
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('BASE_PATH', dirname(__DIR__));
$config = require BASE_PATH . '/config/config.php';
$rpNode = is_file(BASE_PATH . '/storage/replika/node.php') ? (array) (include BASE_PATH . '/storage/replika/node.php') : [];
if (!empty($rpNode['cli_db_host'])) $config['db_host'] = $rpNode['cli_db_host'];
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
