<?php

/** Integrasi WhatsApp Fonnte (api.fonnte.com) — token diatur admin via Pengaturan */
class Fonnte {

    public static function enabled(): bool {
        return setting('fonnte_enabled') === '1' && trim((string) setting('fonnte_token')) !== '';
    }

    /**
     * Normalisasi nomor ke format internasional tanpa "+".
     * 0812… / 812… / +62 812… / 62812… / 620812… / 0062812… → 62812…
     * Nomor luar negeri yang diawali "+kode negara lain" dibiarkan apa adanya.
     */
    public static function normalize(string $phone): string {
        $raw = trim($phone);
        $plus = str_starts_with($raw, '+');
        $d = preg_replace('/\D/', '', $raw) ?? '';
        if ($d === '') return '';
        if (str_starts_with($d, '00')) { $d = substr($d, 2); $plus = true; }
        if (str_starts_with($d, '62')) return '62' . ltrim(substr($d, 2), '0');
        if ($plus) return $d;
        return '62' . ltrim($d, '0');
    }

    /** Nomor siap tampil di pesan WA (diawali "+" agar otomatis terdeteksi & bisa diketuk). */
    public static function display(string $phone): string {
        $n = self::normalize($phone);
        return $n === '' ? '' : '+' . $n;
    }

    /** Tautan chat WhatsApp langsung — terbuka di aplikasi HP, WhatsApp Desktop, atau WhatsApp Web. */
    public static function chatLink(string $phone): string {
        $n = self::normalize($phone);
        return $n === '' ? '' : 'https://wa.me/' . $n;
    }

    /** Kirim pesan teks. Return ['ok'=>bool, 'error'=>string|null, 'response'=>array|null] */
    public static function send(string $target, string $message): array {
        $target = self::normalize($target);
        if ($target === '' || strlen($target) < 9) return ['ok' => false, 'error' => 'Nomor tujuan tidak valid.', 'response' => null];

        $ch = curl_init('https://api.fonnte.com/send');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => ['target' => $target, 'message' => $message, 'countryCode' => '0'],
            CURLOPT_HTTPHEADER => ['Authorization: ' . trim((string) setting('fonnte_token'))],
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_TIMEOUT => 12,
        ]);
        $body = curl_exec($ch);
        $errNo = curl_errno($ch);
        $errMsg = curl_error($ch);
        $http = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($errNo !== 0) return ['ok' => false, 'error' => 'Koneksi ke Fonnte gagal: ' . $errMsg, 'response' => null];
        $decoded = json_decode((string) $body, true);
        $apiOk = is_array($decoded) && (($decoded['status'] ?? false) === true);
        if ($http < 200 || $http >= 300 || !$apiOk) {
            $reason = is_array($decoded) ? ($decoded['reason'] ?? ($decoded['message'] ?? 'Ditolak API Fonnte')) : 'Respons tidak dikenal (HTTP ' . $http . ')';
            return ['ok' => false, 'error' => is_array($reason) ? implode(', ', $reason) : (string) $reason, 'response' => $decoded];
        }
        return ['ok' => true, 'error' => null, 'response' => $decoded];
    }

    /** Jenis notifikasi admin. */
    public const ROUTES = [
        'aduan' => 'Pengaduan warga',
        'chat' => 'Live Chat baru',
        'surat' => 'Pengajuan surat',
        'persetujuan' => 'Surat menunggu persetujuan (Kades/Sekdes)',
        'kontak' => 'Pesan kontak',
        'komentar' => 'Komentar berita (moderasi)',
        'feedback' => 'Survei / feedback warga',
        'keamanan' => 'Peringatan keamanan (screenshot)',
    ];

    /** Jenis yang hanya dikirim bila dipilih secara eksplisit (tidak ikut nomor default lama). */
    private const OPT_IN = ['feedback', 'komentar'];

    /** Daftar admin penerima yang diatur Super Admin. */
    public static function recipients(): array {
        $list = json_decode((string) setting('wa_recipients'), true);
        if (!is_array($list)) return [];
        $out = [];
        foreach ($list as $r) {
            if (!is_array($r)) continue;
            $phone = self::normalize((string) ($r['phone'] ?? ''));
            if (strlen($phone) < 9) continue;
            $out[] = [
                'name' => mb_substr(trim((string) ($r['name'] ?? '')), 0, 80),
                'phone' => $phone,
                'user_id' => max(0, (int) ($r['user_id'] ?? 0)),
                'types' => array_values(array_intersect(array_keys(self::ROUTES), (array) ($r['types'] ?? []))),
                'quick' => !empty($r['quick']),
                'active' => !array_key_exists('active', $r) || !empty($r['active']),
            ];
        }
        return $out;
    }

    /** Tujuan admin untuk satu jenis: [['phone','user_id','quick']]. */
    public static function adminTargets(string $type = ''): array {
        $recipients = self::recipients();
        $out = [];
        if ($recipients) {
            foreach ($recipients as $r) {
                if (!$r['active'] || ($type !== '' && !in_array($type, $r['types'], true))) continue;
                $out[$r['phone']] = ['phone' => $r['phone'], 'user_id' => $r['user_id'], 'quick' => $r['quick']];
            }
            return array_values($out);
        }
        $raw = $type !== '' ? trim((string) setting('wa_route_' . $type)) : '';
        if ($raw === '' && !in_array($type, self::OPT_IN, true)) $raw = trim((string) setting('wa_admin_number'));
        foreach (preg_split('/[,;\s]+/', $raw) ?: [] as $n) {
            $n = self::normalize($n);
            if (strlen($n) >= 9) $out[$n] = ['phone' => $n, 'user_id' => 0, 'quick' => false];
        }
        return array_slice(array_values($out), 0, 5);
    }

    /** Apakah penerima (akun + nomor) boleh menerima/memakai tautan login cepat. */
    public static function quickLoginAllowed(int $userId, string $phone = ''): bool {
        if ($userId < 1) return false;
        $phone = self::normalize($phone);
        if ($phone === '') return false;
        foreach (self::recipients() as $r) {
            if ($r['active'] && $r['quick'] && $r['user_id'] === $userId && $r['phone'] === $phone) return true;
        }
        return false;
    }

    /**
     * Notifikasi non-blocking: ke pemohon (jika diizinkan) dan ke admin sesuai jenis.
     * $ctx: 'contact' => nomor pelapor, 'contact_label' => 'pelapor', 'redirect' => 'admin/…'
     */
    public static function notify(?string $applicantPhone, string $applicantMsg, string $adminMsg = '', string $type = '', array $ctx = []): void {
        if (!self::enabled()) return;
        try {
            if ($applicantPhone && $applicantMsg !== '' && setting('wa_notify_applicant', '1') === '1') {
                $r = self::send($applicantPhone, $applicantMsg);
                log_activity('wa', 'notifikasi', 'WA ke pemohon ' . self::normalize($applicantPhone) . ': ' . ($r['ok'] ? 'terkirim' : 'gagal - ' . $r['error']));
            }
            if ($adminMsg === '' || setting('wa_notify_admin', '1') !== '1') return;
            $body = $adminMsg . self::contactBlock((string) ($ctx['contact'] ?? ''), (string) ($ctx['contact_label'] ?? 'pelapor'));
            $redirect = QuickLogin::safeRedirect((string) ($ctx['redirect'] ?? 'admin/dashboard'));
            foreach (self::adminTargets($type) as $t) {
                $link = $t['quick'] ? QuickLogin::create($t['user_id'], $redirect, $t['phone']) : null;
                $foot = $link
                    ? "\n\n🔑 *Masuk dashboard tanpa password:*\n" . $link . "\n_Sekali pakai, berlaku 24 jam. Jangan teruskan pesan ini._"
                    : "\n\n🔗 Buka dashboard: " . url($redirect);
                $r = self::send($t['phone'], $body . $foot);
                log_activity('wa', 'notifikasi', 'WA ' . ($type ?: 'umum') . ' ke admin ' . $t['phone'] . ': ' . ($r['ok'] ? 'terkirim' : 'gagal - ' . $r['error']));
            }
        } catch (Throwable $e) {
            error_log('Fonnte notify error: ' . $e->getMessage());
        }
    }

    /** Nomor WA admin yang diberikan ke warga saat membalas bot. */
    public static function contactNumber(): string {
        foreach ([setting('wa_autoreply_number'), setting('wa_admin_number')] as $n) {
            $n = self::normalize((string) $n);
            if (strlen($n) >= 9) return $n;
        }
        foreach (self::recipients() as $r) if ($r['active']) return $r['phone'];
        return '';
    }

    /** Kunci rahasia untuk URL webhook Fonnte (dibuat sekali). */
    public static function webhookKey(): string {
        $k = (string) setting('wa_webhook_key');
        if (strlen($k) < 24) { $k = bin2hex(random_bytes(16)); set_setting('wa_webhook_key', $k); }
        return $k;
    }

    /** Balasan otomatis untuk pesan masuk dari warga. Mengembalikan alasan (untuk log/uji). */
    public static function autoReply(array $in): string {
        $err = '';
        $status = self::autoReplyRun($in, $err);
        set_setting('wa_webhook_last', json_encode(['at' => date('Y-m-d H:i:s'), 'sender' => (string) ($in['sender'] ?? ''), 'status' => $status, 'error' => $err], JSON_UNESCAPED_UNICODE));
        return $status;
    }

    private static function autoReplyRun(array $in, string &$err): string {
        if (!self::enabled()) return 'wa-off';
        if (setting('wa_autoreply_enabled', '1') !== '1') return 'off';
        $raw = (string) ($in['sender'] ?? '');
        $isGroup = filter_var($in['isgroup'] ?? false, FILTER_VALIDATE_BOOLEAN);
        if ($raw === '' || $isGroup || !empty($in['member']) || str_contains($raw, '@g.us') || str_contains($raw, '-') || str_contains($raw, 'status')) return 'group';
        $sender = self::normalize($raw);
        if (strlen($sender) < 9) return 'invalid';
        $contact = self::contactNumber();
        if ($contact === '') return 'no-contact';
        if ($sender === self::normalize((string) ($in['device'] ?? ''))) return 'self';
        db_exec("CREATE TABLE IF NOT EXISTS wa_autoreplies (phone VARCHAR(20) PRIMARY KEY, replied_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $last = db_val("SELECT replied_at FROM wa_autoreplies WHERE phone = ?", [$sender]);
        if ($last && strtotime((string) $last) > time() - 3600) return 'throttled';
        $name = trim(mb_substr(strip_tags((string) ($in['name'] ?? '')), 0, 40));
        $msg = 'Halo' . ($name !== '' ? ' ' . $name : '') . ", terima kasih atas pesannya 🙏\n\nNomor ini hanya untuk *notifikasi otomatis* dan tidak dapat membalas pesan."
            . "\n\nSilakan langsung hubungi admin kami:\n📞 " . self::display($contact) . "\n💬 " . self::chatLink($contact);
        $r = self::send($sender, $msg);
        log_activity('wa', 'notifikasi', 'Balasan otomatis ke ' . $sender . ': ' . ($r['ok'] ? 'terkirim' : 'gagal - ' . $r['error']));
        if (!$r['ok']) { $err = (string) $r['error']; return 'failed'; }
        db_exec("REPLACE INTO wa_autoreplies (phone, replied_at) VALUES (?, NOW())", [$sender]);
        return 'sent';
    }

    private static function contactBlock(string $phone, string $label): string {
        $n = self::normalize($phone);
        if (strlen($n) < 9) return '';
        return "\n\n📞 Hubungi {$label}: " . self::display($n) . "\n💬 Chat WhatsApp: " . self::chatLink($n);
    }
}
