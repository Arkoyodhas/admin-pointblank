<?php

class PersetujuanController extends Controller {

    public array $actions = ['index', 'pratinjau', 'setujui', 'tolak', 'ajukan', 'periksa', 'draf'];

    private array $me;

    public function __construct() {
        $this->me = Auth::requireLogin();
        LetterDelivery::ensureSchema();
        LetterApproval::ensure();
    }

    private function requireApprover(): void {
        if (!LetterApproval::isApprover($this->me)) {
            http_response_code(403);
            exit('<div style="font-family:sans-serif;padding:40px;text-align:center"><h2>403</h2><p>Halaman ini khusus akun Kepala Desa / Sekretaris Desa.</p><a href="' . url('admin/dashboard') . '">Kembali</a></div>');
        }
    }

    /** Tampilkan file draf surat (mode unggah file) untuk penyetuju & admin layanan. */
    public function draf($id = null): void {
        if (!LetterApproval::isApprover($this->me) && !can('kelola_layanan')) { http_response_code(403); exit('403'); }
        $r = $this->find($id);
        $path = LetterDelivery::draftDir() . '/' . basename((string) $r['letter_draft_file']);
        if (empty($r['letter_draft_file']) || !is_file($path)) { http_response_code(404); exit('File draf tidak ditemukan.'); }
        header('Cache-Control: no-store, private');
        header('Content-Type: ' . ($r['letter_draft_mime'] ?: 'application/pdf'));
        header('Content-Disposition: inline; filename="draf-' . preg_replace('/[^A-Za-z0-9-]/', '', (string) $r['ticket']) . '.' . pathinfo($path, PATHINFO_EXTENSION) . '"');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    private function find($id): array {
        $r = db_row("SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id = r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        if (!$r) { flash('danger', 'Surat tidak ditemukan.'); redirect('admin/persetujuan'); }
        return $r;
    }

    public function index(): void {
        $this->requireApprover();
        $this->adminView('persetujuan', [
            'pageTitle' => 'Surat Menunggu Persetujuan',
            'rows' => db_all("SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id = r.service_id
                WHERE r.deleted_at IS NULL AND r.approval_status = 'menunggu' ORDER BY r.approval_requested_at ASC LIMIT 100"),
            'recent' => db_all("SELECT r.id, r.ticket, r.nama, r.approval_status, r.approver_name, r.approved_at, s.name AS service_name FROM service_requests r JOIN services s ON s.id = r.service_id
                WHERE r.deleted_at IS NULL AND r.approval_status IN ('disetujui','ditolak') ORDER BY r.approved_at DESC LIMIT 10"),
        ]);
    }

    /** Halaman periksa satu surat: baca surat, cek data, lalu setujui / tolak. */
    public function periksa($id = null): void {
        $this->requireApprover();
        $r = $this->find($id);
        $next = db_val("SELECT id FROM service_requests WHERE deleted_at IS NULL AND approval_status = 'menunggu' AND id <> ? ORDER BY approval_requested_at ASC LIMIT 1", [$r['id']]);
        $this->adminView('persetujuan_periksa', ['pageTitle' => 'Periksa Surat ' . $r['ticket'], 'r' => $r, 'next' => $next, 'signer' => LetterApproval::signer($this->me),
            'waiting' => (int) db_val("SELECT COUNT(*) FROM service_requests WHERE deleted_at IS NULL AND approval_status = 'menunggu'")]);
    }

    public function pratinjau($id = null): void {
        $this->requireApprover();
        $data = PermohonanController::letterData((int) $id, false);
        if (!$data) redirect('admin/persetujuan');
        $this->raw('admin/permohonan_cetak', $data + ['pageTitle' => 'Pratinjau Surat']);
    }

    /** Admin layanan mengirim surat untuk disetujui Kades/Sekdes. */
    public function ajukan($id = null): void {
        if (!Auth::can('kelola_layanan')) { http_response_code(403); exit('403'); }
        verify_csrf();
        $r = $this->find($id);
        if (($r['letter_mode'] ?? '') === 'file' ? empty($r['letter_draft_file']) : empty($r['letter_body'])) { flash('warning', 'Buat isi surat atau unggah file surat terlebih dahulu, lalu kirim ke Kepala Desa.'); redirect('admin/permohonan/buat/' . $r['id']); }
        if (LetterApproval::locked($r)) { flash('warning', 'Surat ini sudah dikirim atau sudah terbit.'); redirect('admin/permohonan/detail/' . $r['id']); }
        LetterApproval::submit($r);
        flash('success', 'Surat dikirim ke Kepala Desa / Sekretaris Desa untuk disetujui.');
        redirect('admin/permohonan/detail/' . $r['id']);
    }

    public function setujui($id = null): void {
        $this->requireApprover();
        verify_csrf();
        $r = $this->find($id);
        if ($r['approval_status'] !== 'menunggu') { flash('warning', 'Surat ini sudah diputuskan sebelumnya.'); redirect('admin/persetujuan'); }
        $signer = LetterApproval::signer($this->me);
        $data = ['approval_status' => 'disetujui', 'approved_by' => (int) $this->me['id'], 'approved_at' => date('Y-m-d H:i:s'),
            'approver_name' => mb_substr((string) $signer['name'], 0, 150), 'approver_title' => mb_substr($signer['title'], 0, 150),
            'tte_signed' => 1, 'status' => 'selesai', 'processed_by' => (int) $this->me['id']];
        if (!$r['letter_number']) {
            $count = (int) db_val("SELECT COUNT(*) FROM service_requests WHERE letter_number IS NOT NULL AND YEAR(updated_at) = YEAR(NOW())") + 1;
            $data['letter_number'] = sprintf('%03d/DS/%s/%d', $count, date('m'), date('Y'));
        }
        $n = db_exec("UPDATE service_requests SET approval_status = 'diproses' WHERE id = ? AND approval_status = 'menunggu'", [$r['id']]);
        if ($n !== 1) { flash('warning', 'Surat ini sudah diputuskan oleh penyetuju lain.'); redirect('admin/persetujuan'); }
        $fileMode = ($r['letter_mode'] ?? '') === 'file' && !empty($r['letter_draft_file']);
        $saved = null;
        if ($fileMode) {
            $saved = !empty($_FILES['stamped']['name']) ? LetterDelivery::store($_FILES['stamped']) : ['error' => 'File surat ber-TTE belum terbentuk. Muat ulang halaman lalu tekan Setujui lagi.'];
            if (isset($saved['error'])) {
                db_exec("UPDATE service_requests SET approval_status = 'menunggu' WHERE id = ? AND approval_status = 'diproses'", [$r['id']]);
                flash('danger', $saved['error']);
                redirect('admin/persetujuan/periksa/' . $r['id']);
            }
        }
        db_update('service_requests', $data, 'id = ?', [$r['id']]);
        log_activity('edit', 'layanan', 'Setujui & TTE surat ' . $r['ticket'] . ' oleh ' . $signer['name']);
        if ($fileMode) {
            @unlink(LetterDelivery::draftDir() . '/' . basename((string) $r['letter_draft_file']));
            db_update('service_requests', ['letter_draft_file' => null], 'id = ?', [$r['id']]);
            LetterDelivery::sendFile(array_merge($r, $data), $saved);
            flash('success', 'Surat disetujui dan selesai. File surat ber-TTE dikirim ke WA pemohon (berlaku 3 hari).');
            redirect('admin/persetujuan');
        }
        if (empty($r['letter_file'])) {
            LetterDelivery::sendOnline(array_merge($r, $data));
            flash('success', 'Surat disetujui dan selesai. TTE dan QR sudah dibubuhkan, dan tautan surat dikirim ke WA pemohon.');
            redirect('admin/persetujuan');
        }
        Fonnte::notify($r['no_hp'], "Halo {$r['nama']}, surat *{$r['service_name']}* Anda telah *disetujui dan ditandatangani elektronik*. ✅\n\nTiket: *{$r['ticket']}*\nNomor Surat: " . ($data['letter_number'] ?? $r['letter_number']) . "\n\nCek status: " . url('layanan/cek?tiket=' . $r['ticket']),
            '', 'surat');
        flash('success', 'Surat disetujui. TTE dan QR verifikasi sudah dibubuhkan.');
        redirect('admin/persetujuan');
    }

    public function tolak($id = null): void {
        $this->requireApprover();
        verify_csrf();
        $r = $this->find($id);
        $reason = mb_substr(trim(strip_tags((string) ($_POST['reason'] ?? ''))), 0, 1000);
        if ($reason === '') { flash('danger', 'Tuliskan alasan penolakan agar admin bisa memperbaiki.'); redirect('admin/persetujuan/periksa/' . $r['id']); }
        db_update('service_requests', ['approval_status' => 'ditolak', 'reject_reason' => $reason, 'approved_by' => (int) $this->me['id'],
            'approved_at' => date('Y-m-d H:i:s'), 'approver_name' => $this->me['name'], 'tte_signed' => 0], 'id = ? AND approval_status = ?', [$r['id'], 'menunggu']);
        log_activity('edit', 'layanan', 'Tolak surat ' . $r['ticket'] . ': ' . $reason);
        Fonnte::notify(null, '', "↩️ *Surat Dikembalikan*\nTiket: {$r['ticket']}\nOleh: {$this->me['name']}\nAlasan: " . mb_substr($reason, 0, 300), 'surat', ['redirect' => 'admin/permohonan/detail/' . $r['id']]);
        flash('success', 'Surat dikembalikan ke admin dengan alasan penolakan.');
        redirect('admin/persetujuan');
    }
}
