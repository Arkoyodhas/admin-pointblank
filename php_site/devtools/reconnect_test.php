<?php
// T1: verify db_stmt/db_ping reconnect after MySQL closes idle connection (error 2006)
define('BASE_PATH', dirname(__DIR__) . '/website');
$config = require BASE_PATH . '/config/config.php';
$GLOBALS['app_config'] = $config;
$_SESSION = [];
require BASE_PATH . '/core/Cache.php';
require BASE_PATH . '/core/Helpers.php';
$id1 = db_val('SELECT CONNECTION_ID()');
db()->exec('SET SESSION wait_timeout = 1');
sleep(3);
try { $v = db_val('SELECT 42'); $id2 = db_val('SELECT CONNECTION_ID()'); echo "db_val after gone-away: $v conn $id1 -> $id2\n"; }
catch (Throwable $e) { echo "FAIL db_val: " . $e->getMessage() . "\n"; }
db()->exec('SET SESSION wait_timeout = 1');
sleep(3);
try { db_ping(); echo "db_ping OK " . db_val('SELECT CONNECTION_ID()') . "\n"; }
catch (Throwable $e) { echo "FAIL db_ping: " . $e->getMessage() . "\n"; }
// Migration dump with gone-away mid-way: kill connection then dump
require BASE_PATH . '/core/Migration.php';
db()->exec('SET SESSION wait_timeout = 1');
sleep(3);
try { $fh = fopen('php://memory', 'w+'); Migration::dump($fh); echo "dump OK bytes=" . ftell($fh) . "\n"; }
catch (Throwable $e) { echo "FAIL dump: " . $e->getMessage() . "\n"; }
