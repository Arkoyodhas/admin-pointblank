<?php
declare(strict_types=1);
// Cron cPanel (opsional): php /home/USER/public_html/tools/cleanup-letters.php  — tiap 30 menit.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }

define('BASE_PATH', dirname(__DIR__));
$GLOBALS['app_config'] = require BASE_PATH . '/config/config.php';
date_default_timezone_set($GLOBALS['app_config']['timezone'] ?? 'Asia/Jakarta');
require BASE_PATH . '/core/Cache.php';
require BASE_PATH . '/core/Helpers.php';
require BASE_PATH . '/core/LetterDelivery.php';

echo 'File surat kedaluwarsa dihapus: ' . LetterDelivery::cleanup(true) . PHP_EOL;
