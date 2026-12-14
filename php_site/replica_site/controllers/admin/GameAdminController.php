<?php

/** Admin Game Desa: pengaturan Gemini/Firebase, soal hari ini, bank soal & teks, pemain, juara. */
class GameAdminController extends Controller {

    public array $actions = ['index', 'save', 'regen', 'soal', 'bank', 'pemain', 'models'];
    private const SOURCES = ['profil' => 'Profil & sejarah desa', 'potensi' => 'Potensi desa', 'umkm' => 'UMKM', 'berita' => 'Berita terbaru', 'layanan' => 'Layanan'];

    public function __construct() { Auth::requirePermission('kelola_tampilan'); GameStore::schema(); }

    private function back(string $tab, string $type = 'success', string $msg = 'Tersimpan.'): void {
        flash($type, $msg);
        redirect('admin/game?tab=' . $tab);
    }
    private function post(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('admin/game');
        verify_csrf();
    }

    public function index(): void {
        $tab = preg_replace('/[^a-z]/', '', (string) ($_GET['tab'] ?? 'pengaturan')) ?: 'pengaturan';
        $data = ['pageTitle' => 'Game Desa', 'tab' => $tab, 'sources' => self::SOURCES];
        if ($tab === 'soal') {
            $row = db_row("SELECT content, source, created_at FROM game_daily WHERE kind = 'kuis' AND day = ?", [GameStore::today()]);
            $data['quiz'] = $row ? ['soal' => json_decode($row['content'], true) ?: [], 'source' => $row['source'], 'at' => $row['created_at']] : null;
            $data['text'] = db_row("SELECT content, source FROM game_daily WHERE kind = 'teks' AND day = ?", [GameStore::today()]);
        }
        if ($tab === 'bank') $data['bank'] = db_all('SELECT * FROM game_bank ORDER BY kind, id DESC');
        if ($tab === 'pemain') {
            $g = array_key_exists($_GET['game'] ?? '', GameStore::GAMES) ? $_GET['game'] : 'ikan';
            $data['game'] = $g;
            $data['players'] = db_all('SELECT id, nickname, score, plays, wins, best_wpm, hidden, updated_at FROM game_scores WHERE game = ? AND month = ? ORDER BY score DESC LIMIT 200', [$g, GameStore::month()]);
            $data['champions'] = GameStore::champions();
        }
        $this->adminView('game', $data);
    }

    public function save(): void {
        $this->post();
        foreach (['gemini_model', 'ikan_duration', 'kuis_count', 'kuis_time', 'banned_names'] as $k) set_setting('game_' . $k, trim((string) ($_POST[$k] ?? '')));
        if (trim((string) ($_POST['gemini_key'] ?? '')) !== '') set_setting('game_gemini_key', trim((string) $_POST['gemini_key']));
        if (isset($_POST['remove_gemini_key'])) set_setting('game_gemini_key', '');
        set_setting('game_ai_sources', implode(',', array_intersect(array_keys(self::SOURCES), (array) ($_POST['ai_sources'] ?? []))));
        set_setting('game_show_home', isset($_POST['show_home']) ? '1' : '0');
        $fb = trim((string) ($_POST['firebase_config'] ?? ''));
        if ($fb !== '') {
            if (preg_match('/\{.*\}/s', $fb, $m)) $fb = $m[0];
            $fb = preg_replace('/([{,]\s*)([A-Za-z_]\w*)\s*:/', '$1"$2":', $fb);
            $cfg = json_decode(str_replace("'", '"', $fb), true);
            if (!is_array($cfg) || empty($cfg['apiKey']) || empty($cfg['databaseURL'])) $this->back('pengaturan', 'danger', 'Konfigurasi Firebase tidak valid. Pastikan ada apiKey dan databaseURL.');
            $allowed = array_intersect_key($cfg, array_flip(['apiKey', 'authDomain', 'databaseURL', 'projectId', 'storageBucket', 'messagingSenderId', 'appId']));
            set_setting('game_firebase_config', json_encode(array_map('strval', $allowed), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES));
        } elseif (isset($_POST['remove_firebase'])) {
            set_setting('game_firebase_config', '');
        }
        $menu = isset($_POST['show_menu']) ? 1 : 0;
        db_exec("UPDATE menus SET is_active = ? WHERE url = 'game' AND location = 'main'", [$menu]);
        Cache::bumpVersion('public');
        log_activity('edit', 'game', 'Ubah pengaturan Game Desa');
        $this->back('pengaturan');
    }

    public function models(): void {
        $this->json(['models' => GameStore::geminiModels()]);
    }

    public function regen(): void {
        $this->post();
        $q = GameStore::dailyQuiz(true);
        $this->back('soal', $q['source'] === 'gemini' ? 'success' : 'warning', $q['source'] === 'gemini' ? 'Soal hari ini dibuat ulang oleh Gemini.' : 'Gemini tidak bisa dihubungi, soal diambil dari bank soal cadangan. Alasan: ' . (GameStore::$geminiError ?: 'tidak diketahui') . '.');
    }

    public function soal(): void {
        $this->post();
        $quiz = GameStore::dailyQuiz();
        $i = (int) ($_POST['i'] ?? -1);
        if (!isset($quiz['soal'][$i])) $this->back('soal', 'danger', 'Soal tidak ditemukan.');
        if (($_POST['do'] ?? '') === 'hapus') {
            if (count($quiz['soal']) <= 3) $this->back('soal', 'danger', 'Minimal 3 soal harus tersisa.');
            array_splice($quiz['soal'], $i, 1);
        } else {
            $o = array_map('trim', (array) ($_POST['o'] ?? []));
            if (trim((string) ($_POST['q'] ?? '')) === '' || count(array_filter($o, 'strlen')) !== 4) $this->back('soal', 'danger', 'Pertanyaan dan 4 pilihan wajib diisi.');
            $quiz['soal'][$i] = ['q' => trim($_POST['q']), 'o' => array_values($o), 'a' => max(0, min(3, (int) $_POST['a'])), 'x' => trim((string) ($_POST['x'] ?? '')), 'tag' => $quiz['soal'][$i]['tag'] ?? 'desa'];
        }
        GameStore::saveDaily('kuis', $quiz['soal'], $quiz['source']);
        $this->back('soal');
    }

    public function bank(): void {
        $this->post();
        $do = (string) ($_POST['do'] ?? '');
        if ($do === 'hapus') db_exec('DELETE FROM game_bank WHERE id = ?', [(int) $_POST['id']]);
        if ($do === 'toggle') db_exec('UPDATE game_bank SET active = 1 - active WHERE id = ?', [(int) $_POST['id']]);
        if ($do === 'teks') {
            $t = trim(preg_replace('/\s+/u', ' ', (string) ($_POST['teks'] ?? '')));
            $n = $t === '' ? 0 : count(explode(' ', $t));
            if ($n < 10 || $n > 60) $this->back('bank', 'danger', 'Teks balapan sebaiknya 25–45 kata (minimal 10, maksimal 60).');
            db_insert('game_bank', ['kind' => 'teks', 'content' => $t]);
        }
        if ($do === 'soal') {
            $o = array_map('trim', (array) ($_POST['o'] ?? []));
            if (trim((string) ($_POST['q'] ?? '')) === '' || count(array_filter($o, 'strlen')) !== 4) $this->back('bank', 'danger', 'Pertanyaan dan 4 pilihan wajib diisi.');
            db_insert('game_bank', ['kind' => 'soal', 'content' => json_encode(['q' => trim($_POST['q']), 'o' => array_values($o), 'a' => max(0, min(3, (int) $_POST['a'])), 'x' => trim((string) ($_POST['x'] ?? '')), 'tag' => 'umum'], JSON_UNESCAPED_UNICODE)]);
        }
        $this->back('bank');
    }

    public function pemain(): void {
        $this->post();
        db_exec('UPDATE game_scores SET hidden = 1 - hidden WHERE id = ?', [(int) ($_POST['id'] ?? 0)]);
        log_activity('edit', 'game', 'Ubah tampil/sembunyi pemain #' . (int) ($_POST['id'] ?? 0));
        $this->back('pemain&game=' . urlencode((string) ($_POST['game'] ?? 'ikan')));
    }
}
