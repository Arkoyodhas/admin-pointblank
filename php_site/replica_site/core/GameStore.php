<?php

/** Pojok Game: skema tabel, pemain, skor & peringkat bulanan, soal/teks harian (Gemini + bank cadangan). */
class GameStore {

    public const GAMES = ['ikan' => 'Tangkap Ikan Kolam', 'kuis' => 'Kuis Pengetahuan Desa', 'balap' => 'Balap Ketik Desa'];
    private const BAD_WORDS = ['anjing', 'babi', 'bangsat', 'kontol', 'memek', 'ngentot', 'goblok', 'tolol', 'bajingan', 'jancok', 'jancuk', 'asu', 'kampret', 'pepek', 'tai', 'fuck', 'shit', 'bitch', 'dick', 'porn', 'judi', 'slot', 'pki'];

    public static function cfg(string $key, string $default = ''): string {
        $v = setting('game_' . $key);
        return $v !== '' ? $v : $default;
    }

    public static function tz(): DateTimeZone { return new DateTimeZone('Asia/Jakarta'); }
    public static function today(): string { return (new DateTime('now', self::tz()))->format('Y-m-d'); }
    public static function month(): string { return (new DateTime('now', self::tz()))->format('Y-m'); }

    public static function schema(): void {
        static $done = false;
        if ($done) return;
        $done = true;
        if (setting('game_schema_v') === '1') return;
        db_exec("CREATE TABLE IF NOT EXISTS game_scores (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, game VARCHAR(20) NOT NULL, month CHAR(7) NOT NULL, player_key CHAR(64) NOT NULL,
            nickname VARCHAR(30) NOT NULL, score INT NOT NULL DEFAULT 0, plays INT NOT NULL DEFAULT 0, wins INT NOT NULL DEFAULT 0,
            best_wpm INT NOT NULL DEFAULT 0, hidden TINYINT(1) NOT NULL DEFAULT 0, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            UNIQUE KEY uq_game_month_player (game, month, player_key), KEY idx_board (game, month, hidden, score)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS game_champions (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, game VARCHAR(20) NOT NULL, month CHAR(7) NOT NULL, rank_no TINYINT NOT NULL,
            nickname VARCHAR(30) NOT NULL, score INT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY uq_champ (game, month, rank_no)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS game_daily (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(10) NOT NULL, day DATE NOT NULL, content MEDIUMTEXT NOT NULL,
            source VARCHAR(20) NOT NULL DEFAULT 'bank', created_at DATETIME DEFAULT CURRENT_TIMESTAMP, UNIQUE KEY uq_daily (kind, day)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS game_bank (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(10) NOT NULL, content TEXT NOT NULL, active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP, KEY idx_kind (kind, active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS game_kuis_plays (
            player_key CHAR(64) NOT NULL, day DATE NOT NULL, score INT NOT NULL DEFAULT 0, answers TEXT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP, PRIMARY KEY (player_key, day)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        self::seedBank();
        if (!db_val("SELECT COUNT(*) FROM menus WHERE url = 'game' AND location = 'main'")) {
            $order = (int) db_val("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM menus WHERE location = 'main' AND parent_id IS NULL");
            db_insert('menus', ['parent_id' => null, 'title' => 'Game Desa', 'url' => 'game', 'icon' => 'bi-controller', 'target' => '_self', 'location' => 'main', 'sort_order' => $order, 'is_active' => 1]);
            if (class_exists('Cache')) { Cache::bumpVersion('public'); Cache::bumpVersion('menus'); }
        }
        set_setting('game_schema_v', '1');
    }

    /** Sekali saja: menu "Pojok Game" jadi "Game Desa", menu Zona Hiburan lama dinonaktifkan. */
    public static function renameMenusOnce(): void {
        if (setting('game_menu_v') === '2') return;
        try {
            db_exec("UPDATE menus SET title = 'Game Desa' WHERE url IN ('game', '/game') AND title IN ('Pojok Game', 'Pojok Game Desa', 'Zona Hiburan')");
            db_exec("UPDATE menus SET is_active = 0 WHERE url IN ('hiburan', '/hiburan')");
            set_setting('game_menu_v', '2');
            if (class_exists('Cache')) { Cache::bumpVersion('public'); Cache::bumpVersion('menus'); }
        } catch (Throwable $e) { error_log('rename game menu: ' . $e->getMessage()); }
    }

    private static function seedBank(): void {
        if (!db_val("SELECT COUNT(*) FROM game_bank WHERE kind = 'teks'")) {
            foreach ([
                'Air beriak tanda tak dalam, air tenang menghanyutkan. Orang yang banyak bicara belum tentu pandai, sedangkan yang pendiam sering menyimpan ilmu yang dalam dan bermanfaat bagi warga desa.',
                'Pagi hari para petani berangkat ke sawah membawa cangkul dan caping. Embun masih menempel di daun padi, burung pipit bernyanyi, dan aliran irigasi mengalir jernih menuju petak sawah.',
                'Berakit-rakit ke hulu, berenang-renang ke tepian. Bersakit-sakit dahulu, bersenang-senang kemudian. Pantun ini mengajarkan bahwa kerja keras hari ini akan membawa hasil manis di kemudian hari.',
                'Gotong royong adalah jiwa desa. Warga bersama-sama membersihkan selokan, memperbaiki jalan, dan membangun balai desa tanpa mengharap upah, karena semua dikerjakan demi kebaikan bersama.',
                'Ringan sama dijinjing, berat sama dipikul. Dalam suka maupun duka, warga desa saling membantu, menjenguk tetangga yang sakit, dan menyumbang tenaga ketika ada hajatan atau musibah.',
                'Di tengah alun-alun berdiri tugu yang menjadi kebanggaan warga. Setiap sore anak-anak bermain di sekitarnya, para orang tua duduk bercengkerama, dan pedagang menjajakan jajanan pasar.',
                'Jalan-jalan ke pasar baru, jangan lupa membeli jamu. Rajin belajar setiap waktu, agar kelak menjadi orang yang berilmu dan dapat membangun desa menjadi lebih maju.',
                'Musyawarah desa menjadi tempat warga menyampaikan usulan pembangunan. Setiap pendapat didengar dengan baik, lalu keputusan diambil bersama agar program desa tepat sasaran dan bermanfaat.',
            ] as $t) db_insert('game_bank', ['kind' => 'teks', 'content' => $t]);
        }
        if (!db_val("SELECT COUNT(*) FROM game_bank WHERE kind = 'soal'")) {
            foreach ([
                ['Apa kepanjangan dari BPD di pemerintahan desa?', ['Badan Permusyawaratan Desa', 'Badan Pembangunan Daerah', 'Biro Pelayanan Desa', 'Badan Perencanaan Desa'], 0, 'BPD adalah Badan Permusyawaratan Desa, mitra kepala desa dalam membahas peraturan desa.'],
                ['Forum warga untuk membahas hal penting desa disebut?', ['Arisan', 'Musyawarah Desa', 'Kenduri', 'Ronda'], 1, 'Musyawarah Desa (Musdes) adalah forum resmi warga, BPD, dan pemerintah desa.'],
                ['Kerja bersama warga tanpa upah demi kepentingan umum disebut?', ['Lembur', 'Magang', 'Gotong royong', 'Borongan'], 2, 'Gotong royong adalah budaya kerja bersama yang menjadi ciri khas desa di Indonesia.'],
                ['Bangunan untuk menyimpan padi hasil panen secara tradisional disebut?', ['Lumbung', 'Pendopo', 'Gazebo', 'Surau'], 0, 'Lumbung dipakai untuk menyimpan cadangan padi agar desa tetap punya persediaan pangan.'],
                ['Alat musik tradisional Jawa yang dimainkan bersama dalam satu set disebut?', ['Angklung', 'Sasando', 'Gamelan', 'Tifa'], 2, 'Gamelan adalah ansambel musik tradisional Jawa yang terdiri dari gong, saron, kendang, dan lainnya.'],
                ['Pengairan sawah yang diatur dengan saluran air disebut?', ['Irigasi', 'Reboisasi', 'Erosi', 'Urbanisasi'], 0, 'Irigasi mengalirkan air ke petak sawah agar padi tumbuh dengan baik.'],
                ['Kepala desa dipilih langsung oleh warga melalui?', ['Pemilu legislatif', 'Pilkades', 'Pilkada', 'Musrenbang'], 1, 'Pemilihan Kepala Desa (Pilkades) diikuti warga desa yang punya hak pilih.'],
                ['Tradisi syukur hasil bumi di desa Jawa sering disebut?', ['Sedekah bumi atau bersih desa', 'Lomba lari', 'Pasar malam', 'Karnaval kota'], 0, 'Sedekah bumi atau bersih desa adalah ungkapan syukur warga atas hasil panen.'],
                ['Kegiatan menjaga keamanan kampung bergiliran pada malam hari disebut?', ['Kerja bakti', 'Ronda atau siskamling', 'Posyandu', 'Karang taruna'], 1, 'Ronda atau siskamling dilakukan warga secara bergiliran untuk menjaga keamanan lingkungan.'],
                ['Layanan kesehatan ibu dan balita yang rutin diadakan di desa adalah?', ['Posyandu', 'Puskesmas keliling kota', 'Apotek', 'Klinik gigi'], 0, 'Posyandu memantau tumbuh kembang balita dan kesehatan ibu setiap bulan.'],
                ['Organisasi kepemudaan di desa disebut?', ['PKK', 'Karang Taruna', 'LPM', 'Linmas'], 1, 'Karang Taruna adalah wadah pemuda desa untuk kegiatan sosial dan kreatif.'],
                ['Tanaman padi paling cocok ditanam di lahan?', ['Gurun', 'Sawah', 'Pantai berpasir', 'Batu kapur'], 1, 'Padi sawah membutuhkan genangan air, sehingga cocok di lahan sawah beririgasi.'],
            ] as [$q, $o, $a, $x]) db_insert('game_bank', ['kind' => 'soal', 'content' => json_encode(['q' => $q, 'o' => $o, 'a' => $a, 'x' => $x, 'tag' => 'umum'], JSON_UNESCAPED_UNICODE)]);
        }
    }

    /* ---------- Pemain ---------- */

    public static function playerKey(): string {
        $id = (string) ($_COOKIE['desa_gp'] ?? '');
        if (!preg_match('/^[a-f0-9]{32}$/', $id)) {
            $id = bin2hex(random_bytes(16));
            setcookie('desa_gp', $id, ['expires' => time() + 400 * 86400, 'path' => '/', 'secure' => !empty($_SERVER['HTTPS']), 'httponly' => true, 'samesite' => 'Lax']);
            $_COOKIE['desa_gp'] = $id;
        }
        return hash('sha256', 'game|' . $id);
    }

    public static function cleanNick(string $nick): ?string {
        $nick = trim(preg_replace('/\s+/u', ' ', $nick));
        if (!preg_match('/^[\p{L}\p{N} ._-]{3,20}$/u', $nick)) return null;
        $flat = preg_replace('/[^a-z]/', '', strtr(mb_strtolower($nick), ['0' => 'o', '1' => 'i', '3' => 'e', '4' => 'a', '5' => 's', '7' => 't', '@' => 'a']));
        foreach (self::BAD_WORDS as $w) {
            if (strlen($w) <= 3 ? preg_match('/\b' . $w . '\b/i', $nick) : str_contains($flat, $w)) return null;
        }
        foreach (array_filter(array_map('trim', explode("\n", self::cfg('banned_names')))) as $b) {
            if (mb_strtolower($b) === mb_strtolower($nick)) return null;
        }
        return $nick;
    }

    /* ---------- Skor & peringkat ---------- */

    public static function record(string $game, int $score, string $nick, array $extra = []): array {
        self::archiveChampions();
        $month = self::month();
        $pk = self::playerKey();
        $row = db_row('SELECT * FROM game_scores WHERE game = ? AND month = ? AND player_key = ?', [$game, $month, $pk]);
        $win = !empty($extra['win']) ? 1 : 0;
        $wpm = (int) ($extra['wpm'] ?? 0);
        if ($row) {
            db_exec('UPDATE game_scores SET nickname = ?, score = GREATEST(score, ?), plays = plays + 1, wins = wins + ?, best_wpm = GREATEST(best_wpm, ?) WHERE id = ?', [$nick, $score, $win, $wpm, $row['id']]);
        } else {
            db_insert('game_scores', ['game' => $game, 'month' => $month, 'player_key' => $pk, 'nickname' => $nick, 'score' => $score, 'plays' => 1, 'wins' => $win, 'best_wpm' => $wpm]);
        }
        $best = (int) db_val('SELECT score FROM game_scores WHERE game = ? AND month = ? AND player_key = ?', [$game, $month, $pk]);
        return ['best' => $best, 'newBest' => !$row || $score > (int) $row['score']] + self::board($game);
    }

    public static function board(string $game): array {
        $month = self::month();
        $pk = self::playerKey();
        $top = db_all('SELECT nickname, score, best_wpm, wins, player_key FROM game_scores WHERE game = ? AND month = ? AND hidden = 0 ORDER BY score DESC, updated_at ASC LIMIT 10', [$game, $month]);
        $mine = db_row('SELECT score, hidden FROM game_scores WHERE game = ? AND month = ? AND player_key = ?', [$game, $month, $pk]);
        $rank = null;
        if ($mine && !(int) $mine['hidden']) $rank = 1 + (int) db_val('SELECT COUNT(*) FROM game_scores WHERE game = ? AND month = ? AND hidden = 0 AND score > ?', [$game, $month, (int) $mine['score']]);
        $fmt = fn($rows) => array_map(fn($r) => ['n' => $r['nickname'], 's' => (int) $r['score'], 'w' => (int) $r['best_wpm'], 'v' => (int) $r['wins'], 'me' => hash_equals($r['player_key'], $pk)], $rows);
        $out = ['top' => $fmt($top), 'rank' => $rank, 'myScore' => $mine ? (int) $mine['score'] : null, 'month' => $month];
        if ($game === 'balap') {
            $out['wpm'] = $fmt(db_all('SELECT nickname, score, best_wpm, wins, player_key FROM game_scores WHERE game = ? AND month = ? AND hidden = 0 AND best_wpm > 0 ORDER BY best_wpm DESC LIMIT 5', [$game, $month]));
            $out['wins'] = $fmt(db_all('SELECT nickname, score, best_wpm, wins, player_key FROM game_scores WHERE game = ? AND month = ? AND hidden = 0 AND wins > 0 ORDER BY wins DESC LIMIT 5', [$game, $month]));
        }
        return $out;
    }

    /** Simpan juara 1-3 untuk bulan yang sudah lewat (dijalankan malas saat ada aktivitas). */
    public static function archiveChampions(): void {
        $month = self::month();
        if (setting('game_archived_upto') === $month) return;
        $months = db_all('SELECT DISTINCT month FROM game_scores WHERE month < ?', [$month]);
        foreach ($months as $m) {
            foreach (array_keys(self::GAMES) as $g) {
                if (db_val('SELECT COUNT(*) FROM game_champions WHERE game = ? AND month = ?', [$g, $m['month']])) continue;
                foreach (db_all('SELECT nickname, score FROM game_scores WHERE game = ? AND month = ? AND hidden = 0 ORDER BY score DESC, updated_at ASC LIMIT 3', [$g, $m['month']]) as $i => $r) {
                    db_insert('game_champions', ['game' => $g, 'month' => $m['month'], 'rank_no' => $i + 1, 'nickname' => $r['nickname'], 'score' => (int) $r['score']]);
                }
            }
        }
        set_setting('game_archived_upto', $month);
    }

    public static function champions(): array {
        self::archiveChampions();
        $out = [];
        foreach (db_all('SELECT * FROM game_champions ORDER BY month DESC, game, rank_no') as $r) $out[$r['month']][$r['game']][] = $r;
        return $out;
    }

    public static function onlineEnabled(): bool {
        $c = json_decode(self::cfg('firebase_config'), true);
        return is_array($c) && !empty($c['apiKey']) && !empty($c['databaseURL']);
    }

    /* ---------- Gemini ---------- */

    public const GEMINI_FALLBACK = ['gemini-flash-lite-latest', 'gemini-3.1-flash-lite', 'gemini-3-flash-preview'];
    public static string $geminiError = '';

    public static function gemini(string $prompt): ?array {
        $key = self::cfg('gemini_key');
        self::$geminiError = '';
        if ($key === '') { self::$geminiError = 'Kunci API belum diisi.'; return null; }
        if (!function_exists('curl_init')) { self::$geminiError = 'Ekstensi PHP cURL tidak aktif di hosting.'; return null; }
        $first = preg_replace('/[^a-zA-Z0-9._-]/', '', self::cfg('gemini_model', 'gemini-flash-latest'));
        $models = array_slice(array_values(array_unique(array_merge([$first], self::GEMINI_FALLBACK))), 0, 3);
        $errors = [];
        foreach ($models as $model) {
            $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/' . $model . ':generateContent');
            curl_setopt_array($ch, [
                CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 30, CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . $key],
                CURLOPT_POSTFIELDS => json_encode(['contents' => [['role' => 'user', 'parts' => [['text' => $prompt]]]], 'generationConfig' => ['responseMimeType' => 'application/json', 'temperature' => 0.8]]),
            ]);
            $res = curl_exec($ch);
            $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $cerr = curl_error($ch);
            curl_close($ch);
            $json = json_decode((string) $res, true);
            if ($res === false || $code !== 200) {
                $msg = $res === false ? 'tidak tersambung (' . $cerr . ')' : 'HTTP ' . $code . ': ' . mb_substr((string) ($json['error']['message'] ?? $res), 0, 160);
                $errors[] = $model . ' ' . $msg;
                error_log('Gemini gagal ' . $model . ' ' . $msg);
                if (in_array($code, [400, 401, 403], true)) break;
                continue;
            }
            $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
            $text = trim(preg_replace('/^```(json)?|```$/m', '', (string) $text));
            $data = json_decode($text, true);
            if (is_array($data)) return $data;
            $errors[] = $model . ' membalas bukan JSON';
        }
        self::$geminiError = implode(' | ', $errors);
        return null;
    }

    public static function geminiModels(): array {
        $key = self::cfg('gemini_key');
        if ($key === '' || !function_exists('curl_init')) return [];
        $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models?pageSize=100');
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 20, CURLOPT_HTTPHEADER => ['x-goog-api-key: ' . $key]]);
        $data = json_decode((string) curl_exec($ch), true);
        curl_close($ch);
        $out = [];
        foreach ($data['models'] ?? [] as $m) {
            if (in_array('generateContent', $m['supportedGenerationMethods'] ?? [], true) && str_contains($m['name'], 'gemini')) $out[] = substr($m['name'], 7);
        }
        return $out;
    }

    /** Bahan teks publik website untuk AI (tanpa data warga). */
    public static function sourceText(): string {
        $src = array_filter(explode(',', self::cfg('ai_sources', 'profil,potensi,umkm,berita,layanan')));
        $parts = ['Nama desa: ' . setting('village_name') . '. ' . setting('village_tagline') . ' ' . setting('village_description') . ' Kecamatan ' . setting('kecamatan') . ', Kabupaten ' . setting('kabupaten') . ', ' . setting('provinsi') . '.'];
        $q = function (string $sql) { try { return db_all($sql); } catch (Throwable $e) { return []; } };
        if (in_array('profil', $src, true)) foreach ($q('SELECT title, content FROM village_profiles LIMIT 12') as $r) $parts[] = $r['title'] . ': ' . $r['content'];
        if (in_array('potensi', $src, true)) foreach ($q('SELECT title, description FROM village_potentials LIMIT 12') as $r) $parts[] = 'Potensi ' . $r['title'] . ': ' . $r['description'];
        if (in_array('umkm', $src, true)) foreach ($q('SELECT name, description FROM umkm_products LIMIT 15') as $r) $parts[] = 'UMKM ' . $r['name'] . ': ' . $r['description'];
        if (in_array('berita', $src, true)) foreach ($q("SELECT title, excerpt FROM news WHERE status = 'published' AND deleted_at IS NULL ORDER BY published_at DESC LIMIT 8") as $r) $parts[] = 'Berita: ' . $r['title'] . '. ' . $r['excerpt'];
        if (in_array('layanan', $src, true)) foreach ($q('SELECT name, description FROM services LIMIT 15') as $r) $parts[] = 'Layanan ' . $r['name'] . ': ' . $r['description'];
        $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(implode("\n", $parts)), ENT_QUOTES, 'UTF-8')));
        return mb_substr($text, 0, 12000);
    }

    private static function validQuestion($q): ?array {
        if (!is_array($q) || !isset($q['q'], $q['o'], $q['a']) || !is_array($q['o']) || count($q['o']) !== 4) return null;
        $a = (int) $q['a'];
        if ($a < 0 || $a > 3) return null;
        $o = array_map(fn($x) => mb_substr(trim((string) $x), 0, 120), array_values($q['o']));
        if (in_array('', $o, true) || trim((string) $q['q']) === '') return null;
        return ['q' => mb_substr(trim((string) $q['q']), 0, 300), 'o' => $o, 'a' => $a, 'x' => mb_substr(trim((string) ($q['x'] ?? '')), 0, 300), 'tag' => ($q['tag'] ?? '') === 'umum' ? 'umum' : 'desa'];
    }

    public static function generateQuiz(): array {
        $n = max(5, min(15, (int) self::cfg('kuis_count', '10')));
        $data = self::gemini("Kamu pembuat kuis untuk website desa di Indonesia. Buat $n soal pilihan ganda berbahasa Indonesia yang ringan dan mendidik HANYA berdasarkan BAHAN berikut. Jangan mengarang fakta yang tidak ada di bahan. Jika bahan kurang, boleh tambahkan soal pengetahuan umum tentang kehidupan desa, budaya Jawa, atau pertanian dan beri tag \"umum\"; soal dari bahan diberi tag \"desa\". Setiap soal punya tepat 4 pilihan, satu benar. Variasikan posisi jawaban benar. Balas JSON: {\"soal\":[{\"q\":\"pertanyaan\",\"o\":[\"A\",\"B\",\"C\",\"D\"],\"a\":0,\"x\":\"penjelasan singkat 1 kalimat\",\"tag\":\"desa\"}]}\n\nBAHAN:\n" . self::sourceText());
        $qs = array_values(array_filter(array_map([self::class, 'validQuestion'], (array) ($data['soal'] ?? []))));
        $source = 'gemini';
        if (count($qs) < 5) {
            if ($data !== null) self::$geminiError = 'Gemini membalas, tapi kurang dari 5 soal yang valid.';
            $source = 'bank';
            $qs = array_values(array_filter(array_map(fn($r) => self::validQuestion(json_decode($r['content'], true)), db_all("SELECT content FROM game_bank WHERE kind = 'soal' AND active = 1 ORDER BY RAND() LIMIT $n"))));
        }
        return ['soal' => array_slice($qs, 0, $n), 'source' => $source];
    }

    public static function dailyQuiz(bool $regenerate = false): array {
        $day = self::today();
        $row = $regenerate ? null : db_row("SELECT content, source FROM game_daily WHERE kind = 'kuis' AND day = ?", [$day]);
        if ($row) return ['soal' => json_decode($row['content'], true) ?: [], 'source' => $row['source']];
        $lock = (int) db_val("SELECT GET_LOCK('desa_game_kuis', 20)");
        try {
            if (!$regenerate && ($row = db_row("SELECT content, source FROM game_daily WHERE kind = 'kuis' AND day = ?", [$day]))) return ['soal' => json_decode($row['content'], true) ?: [], 'source' => $row['source']];
            $quiz = self::generateQuiz();
            self::saveDaily('kuis', $quiz['soal'], $quiz['source']);
            return $quiz;
        } finally {
            if ($lock) db_val("SELECT RELEASE_LOCK('desa_game_kuis')");
        }
    }

    public static function saveDaily(string $kind, $content, string $source): void {
        db_exec('INSERT INTO game_daily (kind, day, content, source) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE content = VALUES(content), source = VALUES(source)', [$kind, self::today(), json_encode($content, JSON_UNESCAPED_UNICODE), $source]);
    }

    public static function dailyText(): ?string {
        $day = self::today();
        $row = db_row("SELECT content FROM game_daily WHERE kind = 'teks' AND day = ?", [$day]);
        if ($row) return json_decode($row['content'], true) ?: null;
        $data = self::gemini("Tulis satu paragraf berbahasa Indonesia sepanjang 30 sampai 40 kata tentang desa berikut untuk latihan mengetik. Gunakan kalimat sederhana tanpa angka, tanpa tanda kutip, dan hanya fakta dari BAHAN. Balas JSON: {\"teks\":\"...\"}\n\nBAHAN:\n" . mb_substr(self::sourceText(), 0, 6000));
        $t = trim(preg_replace('/\s+/u', ' ', (string) ($data['teks'] ?? '')));
        $words = $t === '' ? 0 : count(explode(' ', $t));
        $t = ($words >= 20 && $words <= 55) ? $t : null;
        self::saveDaily('teks', $t, $t ? 'gemini' : 'bank');
        return $t;
    }

    /** Teks balapan: teks harian Gemini bergantian dengan bank teks. */
    public static function raceText(): array {
        $daily = self::dailyText();
        if ($daily && random_int(0, 1) === 0) return ['id' => 'd' . self::today(), 'text' => $daily];
        $r = db_row("SELECT id, content FROM game_bank WHERE kind = 'teks' AND active = 1 ORDER BY RAND() LIMIT 1");
        if ($r) return ['id' => 'b' . $r['id'], 'text' => trim($r['content'])];
        return ['id' => 'd' . self::today(), 'text' => $daily ?: 'Desa yang rukun dan gotong royong akan selalu maju bersama warganya.'];
    }

    public static function textById(string $id): ?string {
        if (preg_match('/^b(\d+)$/', $id, $m)) return db_val("SELECT content FROM game_bank WHERE id = ? AND kind = 'teks'", [(int) $m[1]]) ?: null;
        if (preg_match('/^d(\d{4}-\d{2}-\d{2})$/', $id, $m)) {
            $c = db_val("SELECT content FROM game_daily WHERE kind = 'teks' AND day = ?", [$m[1]]);
            return $c ? (json_decode($c, true) ?: null) : null;
        }
        return null;
    }
}
