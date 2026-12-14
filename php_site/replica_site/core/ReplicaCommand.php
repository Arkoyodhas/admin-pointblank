<?php
/** Perintah WhatsApp Super Admin: STATUS, SINKRON, PINDAH VPS/UTAMA <PIN>, LOG, BANTUAN. */
class ReplicaCommand {
    const HELP = "🤖 *PERINTAH SERVER*\n• STATUS: kondisi kedua server\n• SINKRON: sinkron data sekarang\n• PINDAH VPS <PIN>: alihkan pengunjung ke VPS\n• PINDAH UTAMA <PIN>: kembali ke server utama\n• LOG: 5 error terakhir\n• BANTUAN: daftar perintah";

    /** True bila pesan adalah perintah Super Admin (sudah dibalas). */
    public static function handle(array $in): bool {
        $text = strtoupper(trim(preg_replace('/\s+/', ' ', (string) ($in['message'] ?? $in['text'] ?? ''))));
        if (!preg_match('/^(STATUS|SINKRON|PINDAH (VPS|UTAMA)( \S+)?|LOG|BANTUAN|HELP)$/', $text)) return false;
        $sender = Fonnte::normalize((string) ($in['sender'] ?? ''));
        if (strlen($sender) < 9 || !in_array($sender, CommandCenter::waTargets(), true)) return false;
        $reply = self::run($text, $sender);
        Fonnte::send($sender, $reply);
        log_activity('wa', 'server', 'Perintah WA dari ' . $sender . ': ' . preg_replace('/ \S+$/', ' ****', $text));
        return true;
    }

    private static function forward(string $action): array {
        if (Replica::isReplica()) return ReplicaOps::command($action);
        if (!Replica::configured()) return ['ok' => false, 'error' => 'Server cadangan belum dipasang.'];
        return Replica::callPeer('command', ['action' => $action], 240);
    }

    private static function run(string $text, string $sender): string {
        if ($text === 'BANTUAN' || $text === 'HELP') return self::HELP;
        if ($text === 'STATUS') {
            $local = Replica::localStatus();
            $peer = Replica::role() === 'primary' && Replica::configured() ? Replica::callPeer('status', [], 12) : null;
            return ReplicaOps::statusText($local, $peer && !empty($peer['ok']) ? $peer : null);
        }
        if ($text === 'LOG') {
            $logs = Replica::logs('', 'error', 5) ?: Replica::logs('', 'warning', 5);
            if (!$logs) return '✅ Tidak ada error tercatat di server ini.';
            return "🧾 *5 ERROR TERAKHIR*\n" . implode("\n", array_map(fn($l) => '• [' . strtoupper($l['level']) . '] ' . ($l['last'] ? date('d/m H:i', $l['last']) . ' ' : '') . mb_substr(strtok($l['message'], "\n"), 0, 140) . ($l['count'] > 1 ? ' (×' . $l['count'] . ')' : ''), $logs));
        }
        if ($text === 'SINKRON') {
            $r = self::forward('sync_now');
            return !empty($r['ok']) ? '🔄 ' . ($r['message'] ?? 'Sinkron dijalankan.') : '❌ ' . ($r['error'] ?? 'Gagal');
        }
        if (str_starts_with($text, 'PINDAH ')) {
            $key = 'rp-pin-fail-' . $sender;
            if ((int) Cache::get($key, 0) >= 5) return '⛔ Terlalu banyak PIN salah. Coba lagi 1 jam lagi.';
            $parts = explode(' ', $text);
            $pin = $parts[2] ?? '';
            $hash = setting('rp_pin_hash');
            if ($hash === '') return '⚠️ PIN belum diatur. Atur di Admin > Server Cadangan.';
            if ($pin === '' || !password_verify($pin, $hash)) { Cache::put($key, (int) Cache::get($key, 0) + 1, 3600); return '❌ PIN salah. Format: PINDAH ' . $parts[1] . ' <PIN>'; }
            Cache::forget($key);
            $r = self::forward($parts[1] === 'VPS' ? 'failover' : 'failback');
            return !empty($r['ok']) ? '✅ ' . ($r['message'] ?? 'Berhasil.') : '❌ ' . ($r['error'] ?? 'Gagal');
        }
        return self::HELP;
    }
}
