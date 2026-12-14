<?php
/**
 * Penjaga server cadangan (jalankan di VPS tiap 1 menit):
 *   php /path/website/tools/replika-cron.php            cek utama + sinkron sesuai jadwal
 *   php /path/website/tools/replika-cron.php --sync     paksa sinkron sekarang
 *   php /path/website/tools/replika-cron.php --test     uji coba failover (tanpa ubah DNS)
 */
require __DIR__ . '/_bootstrap.php';
$args = $argv ?? [];
try {
    if (in_array('--test', $args, true)) $r = ReplicaOps::test();
    else $r = ReplicaOps::tick(in_array('--sync', $args, true));
    echo date('Y-m-d H:i:s') . ' ' . json_encode($r, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . PHP_EOL;
} catch (Throwable $e) {
    fwrite(STDERR, 'Replika cron gagal: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
