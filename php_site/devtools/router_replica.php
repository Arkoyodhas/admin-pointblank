<?php
$p = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$f = __DIR__ . '/x' . $p;
$root = '/app/php_site/replica_site';
if ($p !== '/' && is_file($root . $p) && !preg_match('#\.php$#', $p)) return false;
$_SERVER['SCRIPT_NAME'] = '/index.php';
chdir($root);
require $root . '/index.php';
