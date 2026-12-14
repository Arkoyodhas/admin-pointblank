<?php
/* Beranda imersif: loading, latar foto/video, pop-up pengumuman, garis waktu sejarah. */
class Imersif {
    public static function ensure(): void {
        static $done = false;
        if ($done) return;
        $done = true;
        $have = array_column(db_all("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME IN ('history_periods','popup_slides')"), 'TABLE_NAME');
        if (count($have) === 2) return;
        db_exec("CREATE TABLE IF NOT EXISTS history_periods (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, year_label VARCHAR(40) NOT NULL, title VARCHAR(150) NOT NULL, story TEXT NULL,
            media_type VARCHAR(10) NOT NULL DEFAULT 'foto', image VARCHAR(255) NULL, video VARCHAR(255) NULL,
            sort_order INT NOT NULL DEFAULT 99, is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL, KEY idx_order (is_active, sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        db_exec("CREATE TABLE IF NOT EXISTS popup_slides (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(150) NOT NULL, body VARCHAR(400) NULL,
            media_type VARCHAR(10) NOT NULL DEFAULT 'foto', image VARCHAR(255) NULL, video VARCHAR(255) NULL,
            link_url VARCHAR(255) NULL, link_label VARCHAR(60) NULL, sort_order INT NOT NULL DEFAULT 99, is_active TINYINT(1) NOT NULL DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP, updated_at DATETIME NULL, KEY idx_order (is_active, sort_order)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public static function periods(): array {
        try { self::ensure(); return db_all("SELECT * FROM history_periods WHERE is_active = 1 ORDER BY sort_order, id"); }
        catch (Throwable $e) { return []; }
    }

    /** Pop-up aktif untuk halaman ini, atau null. */
    public static function popup(bool $isHome): ?array {
        if (setting('popup_enabled', '0') !== '1') return null;
        if (setting('popup_scope', 'home') === 'home' && !$isHome) return null;
        $today = date('Y-m-d');
        $start = setting('popup_start'); $end = setting('popup_end');
        if (($start && $today < $start) || ($end && $today > $end)) return null;
        try { self::ensure(); $slides = db_all("SELECT * FROM popup_slides WHERE is_active = 1 ORDER BY sort_order, id LIMIT 8"); }
        catch (Throwable $e) { return null; }
        if (!$slides) return null;
        $sig = substr(md5(json_encode(array_map(fn($s) => [$s['id'], $s['updated_at'], $s['title']], $slides)) . $start . $end), 0, 10);
        return ['slides' => $slides, 'freq' => setting('popup_freq', 'daily'), 'sig' => $sig];
    }

    /** Sumber latar beranda per perangkat: ['type' => foto|video, 'src' => url, 'srcset' => string, 'poster' => url]. */
    public static function heroBg(string $dev): array {
        $isD = $dev === 'desktop';
        if (!$isD && setting('hero_bg_mobile_type') === 'sama') return self::heroBg('desktop');
        $defW = $isD ? [768, 1280, 1920, 2560] : [480, 848, 1080];
        $defName = $isD ? 'bg-desktop' : 'bg-mobile';
        $defSet = implode(', ', array_map(fn($w) => asset("img/hero/$defName-$w.webp") . " {$w}w", $defW));
        $defSrc = asset("img/hero/$defName-" . ($isD ? 1920 : 848) . '.webp');
        $img = trim((string) setting("hero_bg_{$dev}_img"));
        $photo = $img !== '' ? ['src' => upload_url($img), 'srcset' => ''] : ['src' => $defSrc, 'srcset' => $defSet];
        $vid = trim((string) setting("hero_bg_{$dev}_video"));
        if (setting("hero_bg_{$dev}_type", 'foto') === 'video' && $vid !== '') {
            return ['type' => 'video', 'src' => upload_url($vid), 'poster' => $photo['src']] + $photo;
        }
        return ['type' => 'foto'] + $photo;
    }
}
