<?php

class PermohonanController extends Controller {

    public array $actions = ['index', 'detail', 'status', 'cetak', 'export', 'delete', 'resend', 'hapus_file', 'tte_settings', 'surat', 'surat_simpan', 'surat_reset', 'buat', 'simpan_surat', 'unggah_surat', 'kembalikan', 'diambil'];

    public function __construct() {
        Auth::requirePermission('kelola_layanan');
        LetterDelivery::ensureSchema();
        LetterDelivery::cleanup();
    }

    public function index(): void {
        LetterApproval::ensure();
        $where = ['r.deleted_at IS NULL']; $params = [];
        $q = trim($_GET['q'] ?? '');
        if ($q !== '') { $where[] = "(r.ticket LIKE ? OR r.nama LIKE ? OR r.nik LIKE ?)"; array_push($params, "%$q%", "%$q%", "%$q%"); }
        $pickupSql = "r.pickup_requested_at IS NOT NULL AND r.picked_up_at IS NULL";
        if (($_GET['status'] ?? '') === 'ambil') $where[] = $pickupSql;
        elseif (!empty($_GET['status'])) { $where[] = "r.status = ?"; $params[] = $_GET['status']; }
        $sql = "SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id=r.service_id
            WHERE " . implode(' AND ', $where) . " ORDER BY ($pickupSql) DESC, r.id DESC";
        $pg = paginate($sql, $params, 20);
        $counts = ['' => 0, 'ambil' => (int) db_val("SELECT COUNT(*) FROM service_requests r WHERE r.deleted_at IS NULL AND $pickupSql")];
        foreach (db_all("SELECT status, COUNT(*) c FROM service_requests WHERE deleted_at IS NULL GROUP BY status") as $c) { $counts[$c['status']] = (int) $c['c']; $counts[''] += (int) $c['c']; }
        $this->adminView('permohonan_list', ['pageTitle' => 'Permohonan Layanan', 'pg' => $pg, 'counts' => $counts]);
    }

    /** Tandai surat sudah diambil warga di kantor (tanda "ingin ambil" hilang dari daftar). */
    public function diambil($id = null): void {
        verify_csrf();
        LetterApproval::ensure();
        $r = $this->find($id);
        if (!$r) redirect('admin/permohonan');
        db_update('service_requests', ['picked_up_at' => date('Y-m-d H:i:s')], 'id = ?', [$r['id']]);
        log_activity('edit', 'layanan', 'Surat diambil di kantor ' . $r['ticket']);
        flash('success', 'Ditandai: surat sudah diambil di kantor.');
        redirect('admin/permohonan/detail/' . $r['id']);
    }

    private function find($id): ?array {
        $r = db_row("SELECT r.*, s.name AS service_name, s.template FROM service_requests r
            JOIN services s ON s.id=r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        return $r ?: null;
    }

    public function detail($id = null): void {
        LetterApproval::ensure();
        $r = $this->find($id);
        if (!$r) redirect('admin/permohonan');
        $code = LetterDelivery::verifyCode($r);
        $oneTime = $_SESSION['letter_link_' . $r['id']] ?? null;
        unset($_SESSION['letter_link_' . $r['id']]);
        $this->adminView('permohonan_detail', [
            'pageTitle' => 'Detail Permohonan ' . $r['ticket'], 'r' => $r,
            'verifyUrl' => LetterDelivery::verifyUrl($code), 'verifyCode' => $code,
            'fileAvailable' => LetterDelivery::isAvailable($r), 'oneTime' => $oneTime,
        ]);
    }

    public function status($id = null): void {
        verify_csrf();
        $r = $this->find($id);
        if (!$r) redirect('admin/permohonan');
        $back = 'admin/permohonan/detail/' . $r['id'];
        $status = in_array($_POST['status'] ?? '', ['baru', 'diproses', 'selesai', 'ditolak'], true) ? $_POST['status'] : $r['status'];
        $mode = ($_POST['delivery_mode'] ?? 'notif') === 'wa' ? 'wa' : 'notif';
        $hasUpload = !empty($_FILES['letter_file']['name']);
        $data = [
            'status' => $status,
            'admin_note' => mb_substr(trim($_POST['admin_note'] ?? ''), 0, 1000) ?: null,
            'letter_number' => trim($_POST['letter_number'] ?? '') ?: null,
            'processed_by' => auth_user()['id'],
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        if ($status === 'selesai') $data['delivery_mode'] = $mode;
        if ($status === 'selesai' && $mode === 'wa' && !$hasUpload && !LetterDelivery::isAvailable($r)) {
            flash('danger', 'Pilih file surat (PDF/JPG/PNG) untuk dikirim lewat WhatsApp.');
            redirect($back);
        }
        if ($status === 'selesai' && $mode === 'wa' && !$r['no_hp']) {
            flash('danger', 'Pemohon tidak mencantumkan nomor WhatsApp. Pilih "Hanya notifikasi selesai" atau hubungi pemohon.');
            redirect($back);
        }
        if ($status === 'selesai' && !$data['letter_number']) {
            $count = (int) db_val("SELECT COUNT(*) FROM service_requests WHERE letter_number IS NOT NULL AND YEAR(updated_at) = YEAR(NOW())") + 1;
            $data['letter_number'] = sprintf('%03d/DS/%s/%d', $count, date('m'), date('Y'));
        }

        $token = null;
        if ($status === 'selesai' && $mode === 'wa' && $hasUpload) {
            $saved = LetterDelivery::store($_FILES['letter_file']);
            if (isset($saved['error'])) { flash('danger', $saved['error']); redirect($back); }
            if (!empty($r['letter_file'])) @unlink(LetterDelivery::dir() . '/' . basename((string) $r['letter_file']));
            $token = LetterDelivery::newToken();
            $data += [
                'letter_file' => $saved['name'], 'letter_mime' => $saved['mime'],
                'letter_token_hash' => LetterDelivery::hash($token),
                'letter_expires_at' => date('Y-m-d H:i:s', time() + LetterDelivery::TTL_HOURS * 3600),
                'letter_downloads' => 0, 'letter_sent_at' => date('Y-m-d H:i:s'),
                'tte_signed' => ($_POST['tte_applied'] ?? '') === '1' && LetterApproval::tteAllowed($r) ? 1 : 0,
            ];
        }
        if (!$token && $status === 'selesai' && $mode === 'wa' && $r['status'] !== 'selesai' && LetterDelivery::isAvailable($r)) {
            $token = LetterDelivery::newToken();
            $data += ['letter_token_hash' => LetterDelivery::hash($token), 'letter_sent_at' => date('Y-m-d H:i:s')];
        }
        db_update('service_requests', $data, 'id = ?', [$r['id']]);
        $fresh = $this->find($r['id']);

        if ($token) {
            $this->deliver($fresh, $token);
        } elseif ($status !== $r['status'] && $r['no_hp']) {
            $statusLabel = ['baru' => 'Baru', 'diproses' => 'Sedang Diproses', 'selesai' => 'Selesai ✅', 'ditolak' => 'Ditolak'][$status] ?? $status;
            $extra = $status === 'selesai' ? "\nNomor Surat: " . ($data['letter_number'] ?: '-') . "\nSilakan ambil surat di kantor desa dengan membawa KTP." : '';
            if ($data['admin_note']) $extra .= "\nCatatan: {$data['admin_note']}";
            Fonnte::notify($r['no_hp'], "Halo {$r['nama']}, status permohonan Anda diperbarui. 📋\n\nTiket: *{$r['ticket']}*\nStatus: *{$statusLabel}*{$extra}", '', 'surat');
            flash('success', 'Status permohonan diperbarui' . (Fonnte::enabled() ? ' dan notifikasi WhatsApp dikirim ke pemohon.' : '.'));
        } else {
            flash('success', 'Status permohonan diperbarui.');
        }
        log_activity('edit', 'layanan', "Update status permohonan {$r['ticket']} menjadi $status" . ($token ? ' + kirim file surat via WA' : ''));
        redirect($back);
    }

    /** Kirim link unduh ke WA pemohon; simpan link sekali tampil untuk admin. */
    private function deliver(array $r, string $token): void {
        $link = LetterDelivery::link($token);
        $msg = LetterDelivery::waMessage($r, $link);
        $_SESSION['letter_link_' . $r['id']] = ['link' => $link, 'wa' => LetterDelivery::waMeLink((string) $r['no_hp'], $msg)];
        if (Fonnte::enabled()) {
            $res = Fonnte::send((string) $r['no_hp'], $msg);
            log_activity('wa', 'notifikasi', 'Kirim link surat ' . $r['ticket'] . ': ' . ($res['ok'] ? 'terkirim' : 'gagal - ' . $res['error']));
            if ($res['ok']) { flash('success', 'Surat tersimpan & link unduh otomatis terkirim ke WhatsApp pemohon.'); return; }
            flash('warning', 'Surat tersimpan, tetapi WhatsApp otomatis gagal: ' . e((string) $res['error']) . '. Gunakan tombol "Kirim manual via WhatsApp".');
            return;
        }
        flash('warning', 'Surat tersimpan. WhatsApp otomatis (Fonnte) belum aktif — gunakan tombol "Kirim manual via WhatsApp" di bawah.');
    }

    public function resend($id = null): void {
        verify_csrf();
        $r = $this->find($id);
        if (!$r) redirect('admin/permohonan');
        if (empty($r['letter_file']) && ($r['approval_status'] ?? '') === 'disetujui') {
            LetterDelivery::sendOnline($r);
            log_activity('wa', 'layanan', "Kirim ulang tautan surat online {$r['ticket']} (berlaku 3 hari baru)");
            flash('success', 'Tautan surat baru (berlaku 3 hari) dikirim ke WA pemohon. Tautan lama tidak berlaku.');
            redirect('admin/permohonan/detail/' . $r['id']);
        }
        if (!LetterDelivery::isAvailable($r)) { flash('danger', 'File surat sudah tidak tersedia (lewat 3 hari / dihapus). Unggah ulang file surat.'); redirect('admin/permohonan/detail/' . $r['id']); }
        $token = LetterDelivery::newToken();
        db_update('service_requests', ['letter_token_hash' => LetterDelivery::hash($token), 'letter_sent_at' => date('Y-m-d H:i:s')], 'id = ?', [$r['id']]);
        $this->deliver($r, $token);
        log_activity('wa', 'layanan', "Kirim ulang link surat {$r['ticket']} (link lama tidak berlaku)");
        redirect('admin/permohonan/detail/' . $r['id']);
    }

    public function hapus_file($id = null): void {
        verify_csrf();
        $r = $this->find($id);
        if ($r) {
            LetterDelivery::removeFile($r);
            log_activity('hapus', 'layanan', "Hapus file surat digital {$r['ticket']}");
            flash('success', 'File surat dihapus. Link unduh tidak berlaku lagi.');
        }
        redirect('admin/permohonan/detail/' . (int) $id);
    }

    public function tte_settings(): void {
        verify_csrf();
        set_setting('tte_signer_name', mb_substr(trim((string) ($_POST['tte_signer_name'] ?? '')), 0, 120));
        set_setting('tte_signer_title', mb_substr(trim((string) ($_POST['tte_signer_title'] ?? '')), 0, 120));
        log_activity('edit', 'layanan', 'Ubah pengaturan TTE');
        flash('success', 'Pengaturan TTE disimpan.');
        redirect('admin/permohonan/detail/' . (int) ($_POST['back'] ?? 0));
    }

    public function cetak($id = null): void {
        $data = self::letterData((int) $id, ($_GET['tte'] ?? '') === '1');
        if (!$data) redirect('admin/permohonan');
        $this->raw('admin/permohonan_cetak', $data + ['pageTitle' => 'Cetak Surat']);
    }

    /** Data cetak surat; TTE hanya bila diminta dan surat sudah disetujui (atau surat lama). */
    public static function letterData(int $id, bool $tte): ?array {
        LetterApproval::ensure();
        $r = db_row("SELECT r.*, s.name AS service_name, s.template FROM service_requests r
            JOIN services s ON s.id=r.service_id WHERE r.id = ?", [$id]);
        if (!$r) return null;
        $r['verify_code'] = LetterDelivery::verifyCode($r);
        $template = $r['template'] ?: "SURAT KETERANGAN\n\nYang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:\n\nNama : {nama}\nNIK : {nik}\nAlamat : {alamat}\n\nSurat ini dibuat untuk keperluan: {keperluan}.\n\nNomor Surat: {nomor_surat}\nTanggal: {tanggal}";
        $isi = strtr($template, [
            '{nama}' => $r['nama'], '{nik}' => $r['nik'], '{alamat}' => $r['alamat'] ?: '-',
            '{keperluan}' => $r['keperluan'] ?: '-', '{nomor_surat}' => $r['letter_number'] ?: '.../DS/.../' . date('Y'),
            '{tanggal}' => tgl_id(date('Y-m-d')),
        ]);
        $isiHtml = !empty($r['letter_body']) ? self::fillBody(LetterFormat::sanitizeBody((string) $r['letter_body']), $r) : null;
        if ($isiHtml === null && ($svcBody = LetterFormat::serviceBody((int) $r['service_id'])) !== '') $isiHtml = self::fillBody($svcBody, $r);
        return [
            'r' => $r, 'isi' => $isi, 'isiHtml' => $isiHtml,
            'tte' => $tte && LetterApproval::tteAllowed($r), 'verifyUrl' => LetterDelivery::verifyUrl($r['verify_code']),
        ];
    }

    public const PLACEHOLDERS = ['{nama}' => 'Nama', '{nik}' => 'NIK', '{alamat}' => 'Alamat', '{keperluan}' => 'Keperluan', '{nomor_surat}' => 'Nomor Surat', '{tanggal}' => 'Tanggal'];

    /** Isi kode isian ({nama}, {nomor_surat}, …) dengan data permohonan, aman untuk HTML. */
    public static function fillBody(string $html, array $r): string {
        return strtr($html, array_map('e', [
            '{nama}' => $r['nama'], '{nik}' => $r['nik'], '{alamat}' => $r['alamat'] ?: '-', '{keperluan}' => $r['keperluan'] ?: '-',
            '{nomor_surat}' => $r['letter_number'] ?: '.../DS/.../' . date('Y'),
            '{tanggal}' => tgl_id(substr((string) ($r['approved_at'] ?: date('Y-m-d')), 0, 10)),
        ]));
    }

    /** Draf awal dari templat layanan (kode isian dibiarkan agar terisi otomatis). */
    private static function starterBody(array $r): string {
        if (($svcBody = LetterFormat::serviceBody((int) $r['service_id'])) !== '') return $svcBody;
        $t = $r['template'] ?: "SURAT KETERANGAN\nNomor: {nomor_surat}\n\nYang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:\n\nNama : {nama}\nNIK : {nik}\nAlamat : {alamat}\n\nSurat ini dibuat untuk keperluan: {keperluan}.\n\nDemikian surat keterangan ini dibuat untuk dipergunakan sebagaimana mestinya.";
        $out = '';
        foreach (preg_split("/\n{2,}/", trim(str_replace("\r", '', $t))) as $i => $para) {
            $out .= ($i === 0 ? '<p style="text-align:center"><b><u>' : '<p>') . nl2br(e($para), false) . ($i === 0 ? '</u></b></p>' : '</p>');
        }
        return $out;
    }

    /** Mode unggah file manual: simpan draf file surat (privat) lalu opsional kirim ke Kepala Desa. */
    public function unggah_surat($id = null): void {
        verify_csrf();
        LetterApproval::ensure();
        $r = db_row("SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        if (!$r) redirect('admin/permohonan');
        $back = 'admin/permohonan/buat/' . $r['id'];
        if (LetterApproval::locked($r)) { flash('warning', 'Surat sedang diperiksa atau sudah terbit.'); redirect($back); }
        $data = ['letter_mode' => 'file', 'letter_drafted_at' => date('Y-m-d H:i:s'), 'letter_drafted_by' => (int) (Auth::user()['id'] ?? 0) ?: null];
        if (!empty($_FILES['draft_file']['name'])) {
            $saved = LetterDelivery::store($_FILES['draft_file'], true);
            if (isset($saved['error'])) { flash('danger', $saved['error']); redirect($back); }
            if (!empty($r['letter_draft_file'])) @unlink(LetterDelivery::draftDir() . '/' . basename((string) $r['letter_draft_file']));
            $data += ['letter_draft_file' => $saved['name'], 'letter_draft_mime' => $saved['mime']];
        } elseif (empty($r['letter_draft_file'])) { flash('danger', 'Pilih file surat (PDF, JPG, atau PNG) terlebih dahulu.'); redirect($back); }
        db_update('service_requests', $data, 'id = ?', [$r['id']]);
        log_activity('edit', 'layanan', 'Unggah file surat ' . $r['ticket']);
        if (($_POST['send'] ?? '') === '1') {
            LetterApproval::submit($r);
            flash('success', 'File surat dikirim ke Kepala Desa / Sekretaris Desa. TTE dibubuhkan otomatis saat disetujui.');
            redirect('admin/permohonan/detail/' . $r['id']);
        }
        flash('success', 'File surat disimpan sebagai draf.');
        redirect($back);
    }

    /** Kembalikan pengajuan ke warga: minta lengkapi syarat lewat tautan, atau tolak & minta ajukan ulang. */
    public function kembalikan($id = null): void {
        verify_csrf();
        LetterApproval::ensure();
        $r = db_row("SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        if (!$r) redirect('admin/permohonan');
        $back = 'admin/permohonan/detail/' . $r['id'];
        if (LetterApproval::locked($r) || $r['status'] === 'selesai') { flash('warning', 'Surat sudah diproses persetujuan atau selesai.'); redirect($back); }
        $note = mb_substr(trim(strip_tags((string) ($_POST['note'] ?? ''))), 0, 1000);
        if ($note === '') { flash('danger', 'Tuliskan catatan kekurangan syarat untuk warga.'); redirect($back); }
        $village = setting('village_name');
        if (($_POST['mode'] ?? '') === 'ulang') {
            db_update('service_requests', ['status' => 'ditolak', 'admin_note' => $note, 'fix_mode' => 'ulang', 'fix_note' => $note, 'fix_status' => null, 'fix_token_hash' => null], 'id = ?', [$r['id']]);
            Fonnte::notify($r['no_hp'], "Halo {$r['nama']}, mohon maaf pengajuan *{$r['service_name']}* (tiket *{$r['ticket']}*) belum bisa kami proses.\n\n📝 Catatan petugas:\n{$note}\n\nSilakan ajukan ulang dengan syarat yang lengkap melalui:\n" . url('layanan'), '', 'surat');
            log_activity('edit', 'layanan', 'Tolak & minta ajukan ulang ' . $r['ticket']);
            flash('success', 'Pengajuan ditolak. Warga diminta mengajukan ulang lewat WhatsApp.');
            redirect($back);
        }
        $token = LetterDelivery::newToken();
        $exp = date('Y-m-d H:i:s', time() + 7 * 86400);
        db_update('service_requests', ['fix_mode' => 'lengkapi', 'fix_note' => $note, 'fix_status' => 'menunggu', 'fix_token_hash' => LetterDelivery::hash($token), 'fix_expires_at' => $exp, 'fix_submitted_at' => null], 'id = ?', [$r['id']]);
        Fonnte::notify($r['no_hp'], "Halo {$r['nama']}, pengajuan *{$r['service_name']}* (tiket *{$r['ticket']}*) perlu dilengkapi.\n\n📝 Catatan petugas:\n{$note}\n\n📎 Kirim kekurangan syarat melalui tautan pribadi berikut (berlaku 7 hari):\n" . url('layanan/lengkapi/' . $token), '', 'surat');
        log_activity('edit', 'layanan', 'Minta warga lengkapi syarat ' . $r['ticket']);
        flash('success', 'Catatan dikirim. Warga diminta melengkapi syarat lewat tautan di WhatsApp.');
        redirect($back);
    }

    /** Halaman membuat / mengedit isi surat sesuai format di pengaturan. */
    public function buat($id = null): void {
        LetterApproval::ensure();
        $r = db_row("SELECT r.*, s.name AS service_name, s.template FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        if (!$r) redirect('admin/permohonan');
        if ($r['status'] === 'baru' || ($r['fix_status'] ?? '') === 'dikirim') {
            db_update('service_requests', ['status' => $r['status'] === 'baru' ? 'diproses' : $r['status'], 'fix_status' => ($r['fix_status'] ?? '') === 'dikirim' ? 'selesai' : $r['fix_status']], 'id = ?', [$r['id']]);
            if ($r['status'] === 'baru') { log_activity('edit', 'layanan', 'Mulai buat surat, status otomatis diproses: ' . $r['ticket']); $r['status'] = 'diproses'; }
        }
        $this->adminView('surat_buat', ['pageTitle' => 'Buat Surat ' . $r['ticket'], 'r' => $r,
            'body' => $r['letter_body'] ? LetterFormat::sanitizeBody((string) $r['letter_body']) : self::starterBody($r), 'locked' => LetterApproval::locked($r)]);
    }

    public function simpan_surat($id = null): void {
        verify_csrf();
        LetterApproval::ensure();
        $r = db_row("SELECT r.*, s.name AS service_name FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.id = ? AND r.deleted_at IS NULL", [(int) $id]);
        if (!$r) redirect('admin/permohonan');
        if (LetterApproval::locked($r)) { flash('warning', 'Surat sedang diperiksa atau sudah terbit, isinya tidak bisa diubah.'); redirect('admin/permohonan/buat/' . $r['id']); }
        $body = LetterFormat::sanitizeBody((string) ($_POST['letter_body'] ?? ''));
        if (trim(strip_tags($body)) === '') { flash('danger', 'Isi surat masih kosong.'); redirect('admin/permohonan/buat/' . $r['id']); }
        db_update('service_requests', ['letter_body' => $body, 'letter_mode' => 'web', 'letter_drafted_at' => date('Y-m-d H:i:s'), 'letter_drafted_by' => (int) (Auth::user()['id'] ?? 0) ?: null], 'id = ?', [$r['id']]);
        $r['letter_mode'] = 'web';
        log_activity('edit', 'layanan', 'Buat/ubah isi surat ' . $r['ticket']);
        if (($_POST['send'] ?? '') === '1') {
            LetterApproval::submit($r);
            flash('success', 'Surat disimpan dan dikirim ke Kepala Desa / Sekretaris Desa untuk disetujui.');
            redirect('admin/permohonan/detail/' . $r['id']);
        }
        flash('success', 'Draf surat disimpan.');
        redirect('admin/permohonan/buat/' . $r['id']);
    }

    /** Pengaturan tampilan surat: format, logo kop, dan kotak TTE. */
    public function surat(): void {
        $svc = LetterFormat::serviceFormat((int) ($_GET['layanan'] ?? 0));
        if ($svc && $svc['settings']) LetterFormat::$override = $svc['settings'];
        $this->adminView('surat_settings', ['pageTitle' => $svc ? 'Format Surat: ' . $svc['name'] : 'Pengaturan Surat', 'svc' => $svc,
            'services' => db_all("SELECT id, name, fmt_mode FROM services WHERE deleted_at IS NULL ORDER BY name")]);
    }

    /** Format khusus layanan dikembalikan ke format umum. */
    public function surat_reset(): void {
        verify_csrf();
        $svc = LetterFormat::serviceFormat((int) ($_POST['layanan_id'] ?? 0));
        if ($svc) {
            db_update('services', ['fmt_mode' => 'default', 'fmt_json' => null, 'fmt_body' => null], 'id = ?', [$svc['id']]);
            log_activity('edit', 'layanan', 'Format surat kembali ke umum: ' . $svc['name']);
            flash('success', 'Format surat "' . $svc['name'] . '" kembali memakai format umum.');
        }
        redirect('admin/permohonan/surat');
    }

    public function surat_simpan(): void {
        verify_csrf();
        $svc = LetterFormat::serviceFormat((int) ($_POST['layanan_id'] ?? 0));
        $back = $svc ? 'admin/permohonan/surat?layanan=' . $svc['id'] : 'admin/permohonan/surat';
        $bag = $svc ? $svc['settings'] : [];
        $set = static function (string $k, string $v) use (&$bag, $svc): void { if ($svc) $bag[$k] = $v; else set_setting($k, $v); };
        $get = static fn(string $k) => $svc ? ($bag[$k] ?? '') : setting($k);
        foreach (['letter_logo', 'letter_logo2'] as $key) {
            if (!empty($_FILES[$key]['name'])) {
                $res = Upload::logo($_FILES[$key], 'branding');
                if (is_array($res)) { flash('danger', $res['error']); redirect($back); }
                $old = $get($key);
                $set($key, $res);
                if ($old && $old !== $res && !$svc) Upload::delete($old);
            } elseif (isset($_POST['remove_' . $key]) && $get($key)) {
                if (!$svc) Upload::delete($get($key));
                $set($key, '');
            }
        }
        $num = static fn(string $k, int $min, int $max, int $def): string => (string) max($min, min($max, (int) ($_POST[$k] ?? $def)));
        $set('tte_qr', $num('tte_qr', 70, 140, 96));
        if (!$svc) {
            set_setting('tte_signer_name', mb_substr(trim((string) ($_POST['tte_signer_name'] ?? '')), 0, 120));
            set_setting('tte_signer_title', mb_substr(trim((string) ($_POST['tte_signer_title'] ?? '')), 0, 120));
        }
        $txt = static fn(string $k, int $max): string => mb_substr(trim(str_replace("\r", '', (string) ($_POST[$k] ?? ''))), 0, $max);
        foreach (['kop_line1' => 150, 'kop_line2' => 150, 'kop_line3' => 150, 'kop_line4' => 300, 'sign_place' => 80, 'sign_label' => 150, 'sign_know_label' => 200, 'sign_know_name' => 120] as $k => $max) $set($k, $txt($k, $max) !== '' ? $txt($k, $max) : (str_starts_with($k, 'kop_line') || $k === 'sign_know_name' ? '-' : ''));
        $pick = static fn(string $k, array $opts, string $def): string => isset($opts[$_POST[$k] ?? '']) ? (string) $_POST[$k] : $def;
        $set('kop_mode', ($_POST['kop_mode'] ?? '') === 'html' ? 'html' : 'lines');
        if (isset($_POST['kop_html'])) $set('kop_html', LetterFormat::sanitizeKop((string) $_POST['kop_html']));
        $set('letter_font', $pick('letter_font', LetterFormat::FONTS, 'times'));
        $set('kop_font', $pick('kop_font', ['same' => 1] + LetterFormat::FONTS, 'same'));
        $set('kop_size1', $num('kop_size1', 8, 24, 13));
        $set('kop_size2', $num('kop_size2', 8, 24, 13));
        $set('kop_size3', $num('kop_size3', 8, 28, 16));
        $set('kop_size4', $num('kop_size4', 7, 16, 9));
        $set('letter_paper', $pick('letter_paper', LetterFormat::PAPERS, 'A4'));
        $set('kop_line_style', $pick('kop_line_style', LetterFormat::LINES, 'double'));
        $set('logo_position', $pick('logo_position', LetterFormat::LOGO_POS, 'left'));
        $set('sign_align', $pick('sign_align', LetterFormat::ALIGN, 'right'));
        $set('letter_font_size', $num('letter_font_size', 10, 14, 12));
        $set('letter_margin_top', $num('letter_margin_top', 5, 40, 15));
        $set('letter_margin_side', $num('letter_margin_side', 10, 40, 25));
        $set('letter_margin_bottom', $num('letter_margin_bottom', 5, 40, 15));
        $set('logo_height', $num('logo_height', 50, 120, 80));
        $set('tte_x', $num('tte_x', -250, 250, 0));
        $set('tte_y', $num('tte_y', -40, 160, 0));
        $set('tte_width', $num('tte_width', 300, 560, 380));
        $set('tte_border', isset($_POST['tte_border']) ? '1' : '0');
        $set('sign_place_date', isset($_POST['sign_place_date']) ? '1' : '0');
        $set('sign_know', isset($_POST['sign_know']) ? '1' : '0');
        if ($svc) {
            db_update('services', ['fmt_mode' => 'khusus', 'fmt_json' => json_encode($bag, JSON_UNESCAPED_UNICODE),
                'fmt_body' => LetterFormat::sanitizeBody((string) ($_POST['fmt_body'] ?? ''))], 'id = ?', [$svc['id']]);
            log_activity('edit', 'layanan', 'Ubah format surat khusus: ' . $svc['name']);
            flash('success', 'Format surat "' . $svc['name'] . '" disimpan. Surat jenis ini kini memakai format khusus.');
            redirect($back);
        }
        log_activity('edit', 'layanan', 'Ubah pengaturan format & logo surat');
        flash('success', 'Pengaturan surat disimpan.');
        redirect('admin/permohonan/surat');
    }

    public function export(): void {
        $rows = db_all("SELECT r.ticket, s.name, r.nik, r.nama, r.no_hp, r.keperluan, r.status, r.letter_number, r.created_at
            FROM service_requests r JOIN services s ON s.id=r.service_id WHERE r.deleted_at IS NULL ORDER BY r.id DESC");
        log_activity('export', 'layanan', 'Export laporan permohonan layanan');
        XLSXWriter::download('laporan-layanan-' . date('Ymd') . '.xlsx',
            ['TIKET', 'LAYANAN', 'NIK', 'NAMA', 'NO HP', 'KEPERLUAN', 'STATUS', 'NO SURAT', 'TANGGAL'],
            array_map('array_values', $rows));
    }

    public function delete($id = null): void {
        verify_csrf();
        $r = db_row("SELECT id, letter_file FROM service_requests WHERE id = ?", [(int) $id]);
        if ($r) LetterDelivery::removeFile($r);
        db_update('service_requests', ['deleted_at' => date('Y-m-d H:i:s')], 'id = ?', [(int) $id]);
        flash('success', 'Permohonan dihapus.');
        redirect('admin/permohonan');
    }
}
