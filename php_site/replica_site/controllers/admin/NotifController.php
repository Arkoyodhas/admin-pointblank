<?php

/** Denyut notifikasi admin: ID terbaru per jenis masukan warga untuk bunyi & toast di tab admin. */
class NotifController extends Controller {

    public array $actions = ['pulse'];

    public function __construct() {
        $prev = $_SESSION['last_activity'] ?? null;
        if (empty($_SESSION['user_id'])) { http_response_code(401); $this->json(['ok' => false]); }
        Auth::requireLogin();
        // Polling latar tidak dihitung aktivitas, agar batas waktu sesi tetap berlaku.
        if ($prev) $_SESSION['last_activity'] = $prev;
    }

    public function pulse(): void {
        if (function_exists('session_write_close')) session_write_close();
        header('Cache-Control: no-store');
        LetterDelivery::cleanup();
        $sources = [
            'surat' => [feature_enabled('services') && can('kelola_layanan'), 'Permohonan surat', 'admin/permohonan/detail/',
                "SELECT r.id, CONCAT(r.nama, ' · ', s.name) AS text FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.deleted_at IS NULL ORDER BY r.id DESC LIMIT 1"],
            'aduan' => [feature_enabled('complaints') && can('kelola_pengaduan'), 'Pengaduan warga', 'admin/pengaduan/detail/',
                "SELECT id, CONCAT(IF(is_anonymous=1,'Anonim',nama), ' · ', category) AS text FROM complaints WHERE deleted_at IS NULL ORDER BY id DESC LIMIT 1"],
            'pesan' => [feature_enabled('contact') && can('kelola_pengaduan'), 'Pesan kontak', 'admin/pesan',
                "SELECT id, CONCAT(name, ' · ', subject) AS text FROM contact_messages ORDER BY id DESC LIMIT 1"],
            'chat' => [feature_enabled('live_chat') && can('balas_chat'), 'Live chat', 'admin/chat',
                "SELECT id, LEFT(body, 80) AS text FROM chat_messages WHERE sender='visitor' ORDER BY id DESC LIMIT 1"],
            'komentar' => [feature_enabled('news') && can('kelola_berita'), 'Komentar berita', 'admin/komentar',
                "SELECT id, CONCAT(name, ': ', LEFT(content, 60)) AS text FROM news_comments ORDER BY id DESC LIMIT 1"],
        ];
        try {
            LetterApproval::ensure();
            if (feature_enabled('services') && can('kelola_layanan')) {
                $sources['layanan'] = [true, 'Kekurangan syarat', 'admin/permohonan/detail/',
                    "SELECT request_id AS id, id AS eid, text FROM service_events WHERE kind = 'lengkapi' ORDER BY id DESC LIMIT 1"];
                $sources['ambil'] = [true, 'Warga akan ambil surat', 'admin/permohonan/detail/',
                    "SELECT request_id AS id, id AS eid, text FROM service_events WHERE kind = 'ambil' ORDER BY id DESC LIMIT 1"];
            }
            if (feature_enabled('services') && LetterApproval::isApprover(auth_user())) $sources['persetujuan'] = [true, 'Persetujuan surat', 'admin/persetujuan/periksa/',
                "SELECT request_id AS id, id AS eid, text FROM service_events WHERE kind = 'persetujuan' ORDER BY id DESC LIMIT 1"];
        } catch (Throwable $e) {
        }
        $items = [];
        foreach ($sources as $type => [$allowed, $label, $link, $sql]) {
            if (!$allowed) continue;
            try {
                $row = db_row($sql);
                $id = (int) ($row['eid'] ?? $row['id'] ?? 0);
                $items[] = [
                    'type' => $type, 'label' => $label, 'id' => $id,
                    'text' => mb_substr((string) ($row['text'] ?? ''), 0, 90),
                    'url' => url(str_ends_with($link, '/') ? $link . (int) ($row['id'] ?? 0) : $link),
                ];
            } catch (Throwable $e) {
                continue;
            }
        }
        $this->json(['ok' => true, 'user' => (int) (auth_user()['id'] ?? 0), 'items' => $items]);
    }
}
