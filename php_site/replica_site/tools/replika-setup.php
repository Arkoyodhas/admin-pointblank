<?php
/**
 * Konfigurasi node server cadangan (VPS):
 *   php tools/replika-setup.php --primary=https://desa.id --primary-ip=1.2.3.4 --vps-url=https://cadangan.id --vps-ip=5.6.7.8 --secret=KUNCI [--cli-db-host=127.0.0.1]
 */
require __DIR__ . '/_bootstrap.php';
$o = getopt('', ['primary:', 'primary-ip:', 'vps-url:', 'vps-ip:', 'secret:', 'cli-db-host::', 'show']);
if (!empty($o['cli-db-host'])) $GLOBALS['app_config']['db_host'] = $o['cli-db-host'];
if (isset($o['show'])) { $n = Replica::node(); if (isset($n['secret'])) $n['secret'] = substr($n['secret'], 0, 6) . '…'; echo json_encode($n, JSON_PRETTY_PRINT) . PHP_EOL; exit; }
foreach (['primary', 'primary-ip', 'vps-url', 'vps-ip', 'secret'] as $k) if (empty($o[$k])) { fwrite(STDERR, "Parameter --$k wajib diisi.\n"); exit(1); }
if (!preg_match('/^[a-f0-9]{64}$/', $o['secret'])) { fwrite(STDERR, "Kunci rahasia harus 64 karakter (salin dari Admin > Server Cadangan di server utama).\n"); exit(1); }
foreach (['primary-ip', 'vps-ip'] as $k) if (!filter_var($o[$k], FILTER_VALIDATE_IP)) { fwrite(STDERR, "--$k bukan IP yang valid.\n"); exit(1); }
$data = ['role' => 'replica', 'primary_url' => rtrim($o['primary'], '/'), 'primary_ip' => $o['primary-ip'], 'vps_url' => rtrim($o['vps-url'], '/'), 'vps_ip' => $o['vps-ip'], 'secret' => $o['secret']];
if (!empty($o['cli-db-host'])) $data['cli_db_host'] = $o['cli-db-host'];
Replica::saveNode($data);
Replica::ensureSchema();
$r = ReplicaOps::checkPrimary();
echo $r['ok'] ? "OK: server utama terhubung ({$r['ms']} ms).\n" : "PERINGATAN: server utama belum bisa dihubungi: {$r['error']}\n";
echo "Kunci tick HTTP: " . hash_hmac('sha256', 'tick', $o['secret']) . PHP_EOL;
