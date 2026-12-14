<?php

/** Persetujuan surat oleh Kepala Desa / Sekretaris Desa sebelum TTE dibubuhkan. */
class LetterApproval {
    public const ROLES = ['kepala-desa' => 'Kepala Desa', 'sekretaris-desa' => 'Sekretaris Desa'];

    public static function ensure(): void {
        static $done = false;
        if ($done) return;
        $done = true;
        $cols = array_column(db_all("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'service_requests'"), 'COLUMN_NAME');
        $add = [
            'approval_status' => "VARCHAR(12) NULL",
            'approval_requested_at' => "DATETIME NULL",
            'approved_by' => "INT UNSIGNED NULL",
            'approved_at' => "DATETIME NULL",
            'approver_name' => "VARCHAR(150) NULL",
            'approver_title' => "VARCHAR(150) NULL",
            'reject_reason' => "TEXT NULL",
            'letter_body' => "MEDIUMTEXT NULL",
            'letter_drafted_at' => "DATETIME NULL",
            'letter_drafted_by' => "INT UNSIGNED NULL",
            'letter_mode' => "VARCHAR(8) NULL",
            'letter_draft_file' => "VARCHAR(80) NULL",
            'letter_draft_mime' => "VARCHAR(40) NULL",
            'fix_status' => "VARCHAR(12) NULL",
            'fix_mode' => "VARCHAR(8) NULL",
            'fix_note' => "TEXT NULL",
            'fix_token_hash' => "CHAR(64) NULL",
            'fix_expires_at' => "DATETIME NULL",
            'fix_submitted_at' => "DATETIME NULL",
            'fix_message' => "TEXT NULL",
            'fix_files' => "TEXT NULL",
            'pickup_requested_at' => "DATETIME NULL",
            'picked_up_at' => "DATETIME NULL",
        ];
        foreach ($add as $c => $def) if (!in_array($c, $cols, true)) db_exec("ALTER TABLE service_requests ADD COLUMN `$c` $def");
        db_exec("CREATE TABLE IF NOT EXISTS service_events (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, request_id INT UNSIGNED NOT NULL, kind VARCHAR(20) NOT NULL,
            text VARCHAR(255) NOT NULL, created_at DATETIME NOT NULL, KEY idx_kind (kind, id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        foreach (self::ROLES as $slug => $name) {
            if (!db_val("SELECT id FROM roles WHERE slug = ?", [$slug])) {
                db_exec("INSERT INTO roles (name, slug, description, created_at, updated_at) VALUES (?,?,?,NOW(),NOW())", [$name, $slug, 'Menyetujui surat layanan sebelum TTE']);
            }
        }
    }

    /** Catat kejadian layanan (muncul di notifikasi dashboard) + kirim WA ke petugas desa. */
    public static function event(array $r, string $kind, string $text, string $waMsg, string $waType = 'surat', string $redirect = ''): void {
        self::ensure();
        db_insert('service_events', ['request_id' => (int) $r['id'], 'kind' => $kind, 'text' => mb_substr($text, 0, 250), 'created_at' => date('Y-m-d H:i:s')]);
        Fonnte::notify(null, '', $waMsg, $waType, ['redirect' => $redirect ?: 'admin/permohonan/detail/' . (int) $r['id']]);
    }

    /** Kirim surat (yang sudah dibuat admin) ke Kades/Sekdes untuk disetujui. */
    public static function submit(array $r): void {
        db_update('service_requests', ['approval_status' => 'menunggu', 'approval_requested_at' => date('Y-m-d H:i:s'), 'reject_reason' => null, 'tte_signed' => 0,
            'status' => $r['status'] === 'baru' ? 'diproses' : $r['status']], 'id = ?', [$r['id']]);
        log_activity('edit', 'layanan', 'Ajukan persetujuan surat ' . $r['ticket']);
        self::event($r, 'persetujuan', "Menunggu persetujuan: {$r['service_name']} · {$r['nama']}",
            "✍️ *Surat Menunggu Persetujuan*\n\nLayanan: {$r['service_name']}\nTiket: {$r['ticket']}\nPemohon: {$r['nama']}\nKeperluan: " . (mb_substr((string) $r['keperluan'], 0, 160) ?: '-'),
            'persetujuan', 'admin/persetujuan/periksa/' . $r['id']);
    }

    /** Surat sedang diperiksa / sudah terbit: isi tidak boleh diubah. */
    public static function locked(array $r): bool {
        return in_array($r['approval_status'] ?? '', ['menunggu', 'diproses', 'disetujui'], true);
    }

    public static function isApprover(?array $u): bool {
        return $u && (isset(self::ROLES[$u['role_slug'] ?? '']) || ($u['role_slug'] ?? '') === 'super-admin');
    }

    /** Nama & jabatan penanda tangan untuk penyetuju. Sekdes → "a.n. Kepala Desa". */
    public static function signer(array $u): array {
        $village = setting('village_name');
        if (($u['role_slug'] ?? '') === 'sekretaris-desa') return ['name' => $u['name'], 'title' => 'a.n. Kepala ' . $village . ' — Sekretaris Desa'];
        if (($u['role_slug'] ?? '') === 'kepala-desa') return ['name' => $u['name'], 'title' => 'Kepala ' . $village];
        return ['name' => setting('tte_signer_name') ?: setting('kepala_desa_nama'), 'title' => setting('tte_signer_title') ?: 'Kepala ' . $village];
    }

    /** TTE boleh tampil: surat lama (tanpa alur persetujuan) atau sudah disetujui. */
    /** TTE hanya setelah disetujui Kades/Sekdes; surat lama yang sudah ber-TTE sebelum pembaruan tetap berlaku. */
    public static function tteAllowed(array $r): bool {
        return ($r['approval_status'] ?? '') === 'disetujui' || (empty($r['approval_status']) && !empty($r['tte_signed']));
    }
}
