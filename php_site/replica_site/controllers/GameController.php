<?php

/** Game Desa publik: halaman game + API skor (tiket sesi server, pengecekan perangkat, batas wajar skor). */
class GameController extends Controller {

    public array $actions = ['ikan', 'kuis', 'balap', 'juara', 'api'];

    public function __construct() { GameStore::schema(); }

    private function page(string $view, string $title, string $desc, array $data = []): void {
        GameStore::playerKey();
        $this->view('game/' . $view, $data + ['pageTitle' => $title . ' - ' . setting('village_name'), 'metaDescription' => $desc, 'gameView' => $view]);
    }

    public function index(): void {
        $boards = [];
        foreach (array_keys(GameStore::GAMES) as $g) $boards[$g] = GameStore::board($g);
        $this->page('index', 'Game Desa', 'Main Tangkap Ikan, Kuis Pengetahuan Desa harian, dan Balap Ketik online bersama warga ' . setting('village_name') . '. Raih peringkat bulanan dan masuk Galeri Juara.', ['boards' => $boards]);
    }
    public function ikan(): void { $this->page('ikan', 'Tangkap Ikan Kolam', 'Tangkap ikan di kolam desa selama 45 detik dan kejar skor tertinggi bulan ini.'); }
    public function kuis(): void { $this->page('kuis', 'Kuis Pengetahuan Desa', 'Kuis harian tentang ' . setting('village_name') . ': 10 soal baru setiap hari.'); }
    public function balap(): void { $this->page('balap', 'Balap Ketik Desa', 'Balap ketik online melawan warga lain dengan sepeda ontel, becak, delman, dan kendaraan desa lainnya.'); }
    public function juara(): void { $this->page('juara', 'Galeri Juara Game Desa', 'Daftar juara bulanan Game Desa ' . setting('village_name') . '.', ['champions' => GameStore::champions()]); }

    private function fail(string $msg, int $code = 400): void {
        http_response_code($code);
        $this->json(['ok' => false, 'error' => $msg, 'device' => Security::deviceCheck('game')]);
    }

    public function api(string $what = ''): void {
        header('Cache-Control: no-store');
        if ($what === 'board') $this->json(['ok' => true] + GameStore::board(array_key_exists($_GET['game'] ?? '', GameStore::GAMES) ? $_GET['game'] : 'ikan'));
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') $this->fail('Metode tidak didukung.', 405);
        if (!hash_equals((string) ($_SESSION['csrf_token'] ?? ''), (string) ($_POST['csrf_token'] ?? ''))) $this->fail('Sesi kedaluwarsa. Muat ulang halaman.', 419);
        if (!Security::rateLimit('game-api', 240, 600)) $this->fail('Terlalu banyak permintaan. Tunggu sebentar.', 429);
        $game = (string) ($_POST['game'] ?? '');
        match ($what) {
            'start' => $this->start($game),
            'question' => $this->question(),
            'answer' => $this->answer(),
            'text' => $this->json(['ok' => true] + GameStore::raceText()),
            'submit' => $this->submit($game),
            default => $this->fail('Tidak ditemukan.', 404),
        };
    }

    private function start(string $game): void {
        $now = microtime(true);
        if ($game === 'ikan') {
            $_SESSION['game_ticket']['ikan'] = ['t' => $now];
            $this->json(['ok' => true, 'duration' => (int) GameStore::cfg('ikan_duration', '45')]);
        }
        if ($game === 'balap') {
            $textId = (string) ($_POST['textId'] ?? '');
            $text = GameStore::textById($textId);
            if ($text === null) $this->fail('Teks balapan tidak ditemukan.');
            $_SESSION['game_ticket']['balap'] = ['t' => $now, 'len' => mb_strlen($text)];
            $this->json(['ok' => true]);
        }
        if ($game !== 'kuis') $this->fail('Game tidak dikenal.');
        $pk = GameStore::playerKey();
        $played = db_row('SELECT score, answers FROM game_kuis_plays WHERE player_key = ? AND day = ?', [$pk, GameStore::today()]);
        $quiz = GameStore::dailyQuiz();
        if ($played) $this->json(['ok' => true, 'played' => true, 'score' => (int) $played['score'], 'review' => $this->review($quiz['soal'], json_decode((string) $played['answers'], true) ?: [])]);
        if (!$quiz['soal']) $this->fail('Soal hari ini belum tersedia.');
        $_SESSION['game_kuis'] = ['day' => GameStore::today(), 'i' => 0, 'score' => 0, 't' => null, 'answers' => [], 'answered' => true];
        $this->json(['ok' => true, 'played' => false, 'count' => count($quiz['soal']), 'time' => (int) GameStore::cfg('kuis_time', '15')]);
    }

    private function review(array $soal, array $answers): array {
        return array_map(fn($q, $i) => ['q' => $q['q'], 'o' => $q['o'], 'a' => $q['a'], 'x' => $q['x'], 'c' => $answers[$i] ?? -1], $soal, array_keys($soal));
    }

    private function kuisState(): array {
        $s = $_SESSION['game_kuis'] ?? null;
        if (!$s || $s['day'] !== GameStore::today()) $this->fail('Sesi kuis habis. Mulai ulang kuis.');
        return $s;
    }

    private function question(): void {
        $s = $this->kuisState();
        $soal = GameStore::dailyQuiz()['soal'];
        if (!$s['answered']) $this->fail('Jawab soal ini dulu.');
        if ($s['i'] >= count($soal)) $this->json(['ok' => true, 'done' => true, 'score' => $s['score']]);
        $q = $soal[$s['i']];
        $_SESSION['game_kuis']['t'] = microtime(true);
        $_SESSION['game_kuis']['answered'] = false;
        $this->json(['ok' => true, 'done' => false, 'i' => $s['i'], 'q' => $q['q'], 'o' => $q['o']]);
    }

    private function answer(): void {
        $s = $this->kuisState();
        if ($s['answered'] || $s['t'] === null) $this->fail('Soal belum dibuka.');
        $soal = GameStore::dailyQuiz()['soal'];
        $q = $soal[$s['i']];
        $limit = (int) GameStore::cfg('kuis_time', '15');
        $elapsed = microtime(true) - $s['t'];
        $choice = (int) ($_POST['choice'] ?? -1);
        $correct = $choice === (int) $q['a'] && $elapsed <= $limit + 1.5;
        $pts = $correct ? 100 + (int) round(50 * max(0, 1 - $elapsed / $limit)) : 0;
        $_SESSION['game_kuis']['score'] += $pts;
        $_SESSION['game_kuis']['answers'][] = $choice;
        $_SESSION['game_kuis']['i']++;
        $_SESSION['game_kuis']['answered'] = true;
        $this->json(['ok' => true, 'correct' => $correct, 'a' => (int) $q['a'], 'x' => $q['x'], 'pts' => $pts, 'score' => $_SESSION['game_kuis']['score'], 'last' => $_SESSION['game_kuis']['i'] >= count($soal)]);
    }

    private function submit(string $game): void {
        if (!array_key_exists($game, GameStore::GAMES)) $this->fail('Game tidak dikenal.');
        $nick = GameStore::cleanNick((string) ($_POST['nick'] ?? ''));
        if ($nick === null) $this->fail('Nama panggilan 3–20 huruf dan tidak boleh berisi kata tidak pantas.');
        if (!Security::verifyDevice('game')) $this->fail('Pengecekan keamanan perangkat gagal. Coba kirim lagi.', 403);
        $now = microtime(true);
        $extra = [];
        if ($game === 'ikan') {
            $t = $_SESSION['game_ticket']['ikan'] ?? null;
            unset($_SESSION['game_ticket']['ikan']);
            $dur = (int) GameStore::cfg('ikan_duration', '45');
            $score = (int) ($_POST['score'] ?? 0);
            $catches = (int) ($_POST['catches'] ?? 0);
            $el = $t ? $now - $t['t'] : 0;
            if (!$t || $el < $dur - 3 || $el > $dur + 120) $this->fail('Permainan tidak sah. Main ulang dari awal.');
            if ($score < 0 || $catches < 0 || $catches > $dur * 5 || $score > $catches * 150 || $score > $dur * 160) $this->fail('Skor tidak wajar dan ditolak.');
        } elseif ($game === 'kuis') {
            $s = $this->kuisState();
            $count = count(GameStore::dailyQuiz()['soal']);
            if ($s['i'] < $count) $this->fail('Kuis belum selesai.');
            $pk = GameStore::playerKey();
            if (db_val('SELECT COUNT(*) FROM game_kuis_plays WHERE player_key = ? AND day = ?', [$pk, $s['day']])) $this->fail('Kuis hari ini sudah dimainkan. Kembali besok!');
            $score = (int) $s['score'];
            db_insert('game_kuis_plays', ['player_key' => $pk, 'day' => $s['day'], 'score' => $score, 'answers' => json_encode($s['answers'])]);
            unset($_SESSION['game_kuis']);
        } else {
            $t = $_SESSION['game_ticket']['balap'] ?? null;
            unset($_SESSION['game_ticket']['balap']);
            if (!$t) $this->fail('Balapan tidak sah.');
            $el = $now - $t['t'];
            $chars = max(0, min((int) $t['len'], (int) ($_POST['chars'] ?? 0)));
            $errors = max(0, (int) ($_POST['errors'] ?? 0));
            $finished = !empty($_POST['finished']) && $chars >= (int) $t['len'];
            $place = max(1, min(8, (int) ($_POST['place'] ?? 8)));
            $players = max(1, min(8, (int) ($_POST['players'] ?? 1)));
            $bot = !empty($_POST['bot']);
            if ($el < 3 || $el > 200) $this->fail('Waktu balapan tidak wajar.');
            $wpm = ($chars / 5) / ($el / 60);
            if ($wpm > 200) $this->fail('Kecepatan mengetik tidak wajar dan ditolak.');
            $acc = $chars + $errors > 0 ? $chars / ($chars + $errors) * 100 : 0;
            $bonus = ($finished && !$bot && $players >= 2) ? ([1 => 50, 2 => 30, 3 => 20, 4 => 10][$place] ?? 5) : 0;
            $score = (int) round($wpm * $acc / 100) + ($finished ? 20 : 0) + $bonus;
            $extra = ['wpm' => (int) round($wpm), 'win' => $finished && !$bot && $players >= 2 && $place === 1, 'acc' => (int) round($acc)];
        }
        $res = GameStore::record($game, $score, $nick, $extra);
        $this->json(['ok' => true, 'score' => $score, 'extra' => $extra, 'device' => Security::deviceCheck('game')] + $res);
    }
}
