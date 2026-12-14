<?php

/** Tautan login cepat sekali pakai untuk admin penerima notifikasi WhatsApp. */
class QuickLogin {
    private const TTL = 86400;

    public static function ensure(): void {
        static $checked = false;
        if ($checked) return;
        $checked = true;
        db_exec("CREATE TABLE IF NOT EXISTS `admin_login_links` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `token_hash` CHAR(64) NOT NULL,
            `user_id` INT UNSIGNED NOT NULL,
            `recipient_phone` VARCHAR(20) NOT NULL DEFAULT '',
            `redirect` VARCHAR(255) NOT NULL DEFAULT 'admin/dashboard',
            `expires_at` DATETIME NOT NULL,
            `used_at` DATETIME NULL,
            `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`), UNIQUE KEY `uq_token` (`token_hash`), KEY `idx_exp` (`expires_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    /** Hanya izinkan tujuan di dalam panel admin. */
    public static function safeRedirect(string $path): string {
        $path = ltrim(trim($path), '/');
        return preg_match('#^admin(/[A-Za-z0-9_\-/]*)?(\?[A-Za-z0-9=&_\-%.]*)?$#', $path) ? $path : 'admin/dashboard';
    }

    private static function eligibleUser(int $userId): ?array {
        if ($userId < 1) return null;
        $u = db_row("SELECT u.*, r.slug AS role_slug FROM users u JOIN roles r ON r.id = u.role_id WHERE u.id = ? AND u.is_active = 1 LIMIT 1", [$userId]);
        if (!$u || ($u['role_slug'] ?? '') === 'super-admin') return null;
        if ($u['locked_until'] && strtotime((string) $u['locked_until']) > time()) return null;
        return $u;
    }

    /** Base URL tepercaya: config base_url, atau SERVER_NAME (bukan header Host dari pengunjung). */
    private static function trustedBase(): string {
        $cfg = rtrim((string) cfg('base_url', ''), '/');
        if ($cfg !== '' && preg_match('#^https?://#i', $cfg)) return $cfg;
        $host = strtolower(trim((string) ($_SERVER['SERVER_NAME'] ?? '')));
        if (!preg_match('/^[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?$/', $host)) return base_url();
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $port = (int) ($_SERVER['SERVER_PORT'] ?? ($https ? 443 : 80));
        $portPart = ($https && $port !== 443) || (!$https && $port !== 80) ? ':' . $port : '';
        $dir = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
        return ($https ? 'https' : 'http') . '://' . $host . $portPart . $dir;
    }

    /** Buat tautan untuk satu admin penerima; null bila akun tidak memenuhi syarat. */
    public static function create(int $userId, string $redirect, string $recipientPhone = ''): ?string {
        try {
            if (!Fonnte::quickLoginAllowed($userId, $recipientPhone) || !self::eligibleUser($userId)) return null;
            self::ensure();
            if (mt_rand(1, 20) === 1) db_exec("DELETE FROM admin_login_links WHERE expires_at < NOW() - INTERVAL 7 DAY");
            $token = bin2hex(random_bytes(24));
            db_insert('admin_login_links', [
                'token_hash' => hash('sha256', $token),
                'user_id' => $userId,
                'recipient_phone' => Fonnte::normalize($recipientPhone),
                'redirect' => self::safeRedirect($redirect),
                'expires_at' => date('Y-m-d H:i:s', time() + self::TTL),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
            return self::trustedBase() . '/admin/masuk/' . $token;
        } catch (Throwable $e) {
            error_log('QuickLogin create: ' . $e->getMessage());
            return null;
        }
    }

    public static function validFormat(string $token): bool {
        return preg_match('/^[a-f0-9]{48}$/', $token) === 1;
    }

    /** Pakai tautan (sekali). Return ['user' => array, 'redirect' => string] atau null. */
    public static function consume(string $token): ?array {
        if (!self::validFormat($token)) return null;
        self::ensure();
        $hash = hash('sha256', $token);
        $n = db_exec("UPDATE admin_login_links SET used_at = NOW() WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW()", [$hash]);
        if ($n !== 1) return null;
        $row = db_row("SELECT user_id, recipient_phone, redirect FROM admin_login_links WHERE token_hash = ? LIMIT 1", [$hash]);
        if (!$row || !Fonnte::quickLoginAllowed((int) $row['user_id'], (string) $row['recipient_phone'])) return null;
        $u = self::eligibleUser((int) $row['user_id']);
        return $u ? ['user' => $u, 'redirect' => self::safeRedirect((string) $row['redirect'])] : null;
    }
}
