<?php

class AuthController extends Controller {

    public function login(): void {
        if (auth_user()) redirect('admin/dashboard');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->softCsrf('admin/login');
            $ipFailKey = 'login-fail-ip-' . hash('sha256', Visitor::ip());
            if ((int) Cache::get($ipFailKey, 0) >= 20) { flash('danger', 'Terlalu banyak percobaan login gagal dari jaringan Anda. Tunggu 15 menit.'); redirect('admin/login'); }
            if (!Security::rateLimit('login', 10, 300)) { flash('danger', 'Terlalu banyak percobaan. Tunggu beberapa menit.'); redirect('admin/login'); }
            if (!Security::verifyDevice('login')) { flash('danger', 'Pengecekan keamanan perangkat gagal. Muat ulang halaman lalu coba lagi.'); redirect('admin/login'); }
            $res = Auth::attempt(trim($_POST['login'] ?? ''), $_POST['password'] ?? '', isset($_POST['remember']));
            if ($res['ok']) redirect('admin/dashboard');
            Cache::put($ipFailKey, (int) Cache::get($ipFailKey, 0) + 1, 900);
            flash('danger', $res['msg']);
            redirect('admin/login');
        }
        $this->raw('admin/login', ['pageTitle' => 'Login Admin', 'mode' => 'login']);
    }

    /** Login cepat dari tautan WhatsApp: GET menampilkan halaman yang langsung mengirim POST, POST memakai tautan. */
    public function quick($token = null): void {
        $token = strtolower(trim((string) $token));
        $invalid = static function (): void {
            flash('warning', 'Tautan login cepat sudah dipakai, kedaluwarsa, atau tidak berlaku. Silakan login seperti biasa.');
            redirect('admin/login');
        };
        if (!QuickLogin::validFormat($token)) $invalid();
        header('Cache-Control: no-store, private');
        header('Referrer-Policy: no-referrer');
        header('X-Robots-Tag: noindex, nofollow');
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $action = e(url('admin/masuk/' . $token));
            echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex,nofollow"><title>Masuk ke dashboard…</title>'
                . '<style>body{margin:0;min-height:100vh;display:grid;place-items:center;font-family:system-ui,-apple-system,"Segoe UI",sans-serif;background:#0b3d2e;color:#eaf5ef;text-align:center;padding:24px}'
                . '.c{max-width:360px}.s{width:42px;height:42px;margin:0 auto 18px;border-radius:50%;border:3px solid rgba(255,255,255,.2);border-top-color:#e8b44c;animation:r 1s linear infinite}'
                . '@keyframes r{to{transform:rotate(360deg)}}button{margin-top:14px;padding:12px 22px;border:0;border-radius:999px;background:#e8b44c;color:#1d2a22;font-weight:700;font-size:15px;cursor:pointer}</style></head>'
                . '<body><form class="c" method="post" action="' . $action . '" id="ql" data-testid="quick-login-form">' . csrf_field()
                . '<div class="s" aria-hidden="true"></div><p>Memasukkan Anda ke dashboard admin ' . e(setting('village_name')) . '…</p>'
                . '<noscript><p>JavaScript nonaktif. Ketuk tombol di bawah.</p></noscript><button type="submit" data-testid="quick-login-submit">Masuk sekarang</button></form>'
                . '<script>document.getElementById("ql").querySelector("button").style.visibility="hidden";setTimeout(function(){document.getElementById("ql").submit();},150);setTimeout(function(){document.getElementById("ql").querySelector("button").style.visibility="visible";},2500);</script></body></html>';
            return;
        }
        verify_csrf();
        if (!Security::rateLimit('quick-login', 10, 300)) $invalid();
        $res = QuickLogin::consume($token);
        if (!$res) {
            log_activity('login_gagal', 'auth', 'Tautan login cepat WA tidak berlaku');
            $invalid();
        }
        if (!empty($_SESSION['user_id']) && (int) $_SESSION['user_id'] !== (int) $res['user']['id']) Auth::logout(false);
        Auth::loginUser($res['user'], false, 'tautan_wa');
        redirect($res['redirect']);
    }

    /** Login gagal karena token/sesi kedaluwarsa: tampilkan form baru dengan token segar, bukan layar error. */
    private function softCsrf(string $back): void {
        if (csrf_valid()) return;
        csrf_rotate();
        error_log('CSRF login ditolak: sesi ' . (empty($_COOKIE[session_name()]) ? 'tanpa cookie' : 'tidak cocok') . ' | save_path=' . ini_get('session.save_path'));
        flash('warning', 'Sesi halaman login sudah kedaluwarsa. Silakan masukkan ulang username dan password Anda.');
        redirect($back);
    }

    public function logout(): void {
        $t = (string) ($_POST['csrf_token'] ?? $_GET['t'] ?? '');
        if (!empty($_SESSION['user_id']) && ($t === '' || !hash_equals(csrf_token(), $t))) {
            flash('warning', 'Klik tombol Keluar dari menu akun untuk keluar dengan aman.');
            redirect('admin/dashboard');
        }
        Auth::logout();
        flash('success', 'Anda telah keluar dengan aman.');
        redirect('admin/login');
    }

    public function forgot(): void {
        $token = trim((string) ($_POST['token'] ?? $_GET['token'] ?? ''));
        $uid = (int) ($_POST['uid'] ?? $_GET['uid'] ?? 0);
        $isResetSubmit = $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password_baru']);

        if ($isResetSubmit) {
            $this->softCsrf('admin/lupa-password');
            $isOtp = preg_match('/^\d{6}$/', $token) === 1;
            if ($isOtp) {
                $uid = (int) ($_SESSION['reset_otp_uid'] ?? 0);
                if ($uid > 0 && !Security::rateLimitPersistent('reset-otp-' . $uid, 5, 600)) {
                    db_update('users', ['reset_token' => null, 'reset_expires' => null], 'id = ?', [$uid]);
                    unset($_SESSION['reset_otp_uid'], $_SESSION['reset_otp_mask']);
                    flash('danger', 'Terlalu banyak percobaan kode OTP. Kode dibatalkan, silakan minta kode baru.');
                    redirect('admin/lupa-password');
                }
            }
            if (!Security::rateLimit('reset-password-' . $uid, 5, 600)) {
                flash('danger', 'Terlalu banyak percobaan reset. Silakan coba lagi beberapa menit.');
                redirect('admin/lupa-password?token=' . rawurlencode($token) . '&uid=' . $uid);
            }

            $u = $this->validResetUser($uid, $token);
            if (!$u && $isOtp && $uid > 0) {
                $fails = (int) Cache::get('otp-fail-' . $uid, 0) + 1;
                Cache::put('otp-fail-' . $uid, $fails, 3600);
                if ($fails % 5 === 0) {
                    db_update('users', ['reset_token' => null, 'reset_expires' => null], 'id = ?', [$uid]);
                    unset($_SESSION['reset_otp_uid'], $_SESSION['reset_otp_mask']);
                    flash('danger', 'Terlalu banyak percobaan kode OTP. Kode dibatalkan, silakan minta kode baru.');
                    redirect('admin/lupa-password');
                }
            }
            if (!$u) {
                flash('danger', 'Kode OTP / token reset tidak valid atau kedaluwarsa.');
                redirect(isset($_SESSION['reset_otp_uid']) ? 'admin/lupa-password?step=otp' : 'admin/lupa-password');
            }

            $pass = (string) ($_POST['password_baru'] ?? '');
            $confirm = (string) ($_POST['password_konfirmasi'] ?? '');
            if (strlen($pass) < 8) {
                flash('danger', 'Password minimal 8 karakter.');
                redirect(isset($_SESSION['reset_otp_uid']) ? 'admin/lupa-password?step=otp' : 'admin/lupa-password?token=' . rawurlencode($token) . '&uid=' . $uid);
            }
            if ($pass !== $confirm) {
                flash('danger', 'Konfirmasi password tidak cocok.');
                redirect(isset($_SESSION['reset_otp_uid']) ? 'admin/lupa-password?step=otp' : 'admin/lupa-password?token=' . rawurlencode($token) . '&uid=' . $uid);
            }

            db_update('users', [
                'password' => password_hash($pass, PASSWORD_BCRYPT),
                'reset_token' => null,
                'reset_expires' => null,
                'remember_token' => null,
                'must_change_password' => 0,
                'failed_attempts' => 0,
                'locked_until' => null,
            ], 'id = ?', [$uid]);

            unset($_SESSION['reset_otp_uid'], $_SESSION['reset_otp_mask']);
            Cache::put('otp-fail-' . $uid, 0, 60);
            Cache::put('otp-req-' . $uid, 0, 60);
            log_activity('reset_password', 'auth', 'Password akun #' . $uid . ' berhasil direset melalui OTP WhatsApp.');
            flash('success', 'Password berhasil diganti. Silakan login dengan password baru.');
            redirect('admin/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->softCsrf('admin/lupa-password');
            if (!Security::rateLimit('forgot', 3, 600) || !Security::rateLimitPersistent('forgot-ip', 6, 900)) {
                flash('danger', 'Terlalu banyak permintaan. Silakan coba lagi beberapa menit.');
                redirect('admin/lupa-password');
            }
            if (!Security::verifyDevice('forgot')) {
                flash('danger', 'Pengecekan keamanan perangkat gagal. Muat ulang halaman lalu coba lagi.');
                redirect('admin/lupa-password');
            }

            $identity = trim((string) ($_POST['identity'] ?? ''));
            $phone = normalize_phone_id($identity);
            $u = null;
            if ($identity !== '' && mb_strlen($identity) <= 100) {
                $u = db_row("SELECT id, name, phone FROM users WHERE is_active = 1 AND username = ? LIMIT 1", [$identity]);
                if (!$u && $phone !== '') {
                    foreach (db_all("SELECT id, name, phone FROM users WHERE is_active = 1 AND phone IS NOT NULL AND phone <> ''") as $cand) {
                        if (Fonnte::normalize((string) $cand['phone']) === Fonnte::normalize($phone)) { $u = $cand; break; }
                    }
                }
            }
            if (!Fonnte::enabled()) {
                flash('danger', 'Layanan WhatsApp (Fonnte) belum aktif. Hubungi Super Admin untuk reset password.');
                redirect('admin/lupa-password');
            }
            $reqCount = $u ? (int) Cache::get('otp-req-' . $u['id'], 0) : 0;
            if ($u) Cache::put('otp-req-' . $u['id'], $reqCount + 1, 3600);
            if ($u && trim((string) $u['phone']) !== '' && $reqCount < 3 && (int) Cache::get('otp-fail-' . $u['id'], 0) < 10) {
                $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                db_update('users', [
                    'reset_token' => hash('sha256', $otp),
                    'reset_expires' => date('Y-m-d H:i:s', time() + 600),
                ], 'id = ?', [$u['id']]);
                $r = Fonnte::send((string) $u['phone'], "🔐 *Kode Reset Password*\n\nKode OTP Anda: *{$otp}*\nBerlaku 10 menit. Jangan bagikan kode ini kepada siapa pun, termasuk petugas.\n\n- Admin " . setting('village_name'));
                log_activity('forgot_password', 'auth', 'OTP reset password via WA untuk akun #' . $u['id'] . ': ' . ($r['ok'] ? 'terkirim' : 'gagal - ' . $r['error']));
                $_SESSION['reset_otp_uid'] = (int) $u['id'];
                $_SESSION['reset_otp_mask'] = substr(Fonnte::normalize((string) $u['phone']), 0, 4) . '••••' . substr(Fonnte::normalize((string) $u['phone']), -3);
            } else {
                $_SESSION['reset_otp_uid'] = 0;
                $_SESSION['reset_otp_mask'] = 'yang terdaftar';
            }
            flash('success', 'Jika akun terdaftar dan memiliki nomor WhatsApp, kode OTP telah dikirim.');
            redirect('admin/lupa-password?step=otp');
        }

        if (($_GET['step'] ?? '') === 'otp' && isset($_SESSION['reset_otp_uid'])) {
            $this->raw('admin/login', [
                'pageTitle' => 'Verifikasi OTP',
                'mode' => 'otp',
                'token' => '',
                'uid' => 0,
                'maskedPhone' => (string) ($_SESSION['reset_otp_mask'] ?? ''),
            ]);
            return;
        }

        if ($token !== '' || $uid > 0) {
            $u = $this->validResetUser($uid, $token);
            if (!$u) {
                flash('danger', 'Token reset tidak valid atau kedaluwarsa.');
                redirect('admin/lupa-password');
            }

            $this->raw('admin/login', [
                'pageTitle' => 'Reset Password',
                'mode' => 'reset',
                'token' => $token,
                'uid' => $uid,
            ]);
            return;
        }

        $this->raw('admin/login', ['pageTitle' => 'Lupa Password', 'mode' => 'forgot']);
    }


    private function resetBaseUrl(): string {
        $configured = rtrim((string) cfg('base_url', ''), '/');
        if ($configured !== '' && filter_var($configured, FILTER_VALIDATE_URL)
            && in_array(strtolower((string) parse_url($configured, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            return $configured;
        }

        $serverName = strtolower(trim((string) ($_SERVER['SERVER_NAME'] ?? 'localhost')));
        if (!preg_match('/^(?:[a-z0-9](?:[a-z0-9.-]*[a-z0-9])?|localhost)$/', $serverName)) {
            $serverName = 'localhost';
        }
        $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
        $scheme = $https ? 'https' : 'http';
        $port = (int) ($_SERVER['SERVER_PORT'] ?? ($https ? 443 : 80));
        $portPart = ($https && $port !== 443) || (!$https && $port !== 80) ? ':' . $port : '';
        $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');

        return $scheme . '://' . $serverName . $portPart . $dir;
    }

    private function validResetUser(int $uid, string $token): ?array {
        if ($uid < 1 || !preg_match('/^([a-f0-9]{64}|\d{6})$/i', $token)) return null;

        $u = db_row(
            "SELECT id, reset_token, reset_expires
             FROM users
             WHERE id = ? AND is_active = 1 AND reset_expires IS NOT NULL AND reset_expires > NOW()
             LIMIT 1",
            [$uid]
        );
        if (!$u || empty($u['reset_token'])) return null;

        return hash_equals((string) $u['reset_token'], hash('sha256', $token)) ? $u : null;
    }
}
