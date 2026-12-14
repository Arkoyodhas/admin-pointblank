<?php

/** Buat draf berita dari link postingan Facebook / TikTok publik (tanpa kunci API). */
class SocialImport {
    public const PLATFORMS = ['facebook' => 'Facebook', 'tiktok' => 'TikTok'];

    public static function ensure(): void {
        static $done = false;
        if ($done) return;
        $done = true;
        $cols = array_column(db_all("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'news'"), 'COLUMN_NAME');
        if (!in_array('source_platform', $cols, true)) db_exec("ALTER TABLE news ADD COLUMN source_platform VARCHAR(12) NULL");
        if (!in_array('source_url', $cols, true)) db_exec("ALTER TABLE news ADD COLUMN source_url VARCHAR(500) NULL, ADD INDEX idx_news_source_url (source_url(191))");
    }

    /** Validasi link: hanya domain resmi Facebook / TikTok lewat https. */
    public static function detect(string $url, string $platform): ?string {
        $p = parse_url(trim($url));
        if (!$p || ($p['scheme'] ?? '') !== 'https' || empty($p['host'])) return null;
        $host = strtolower($p['host']);
        $ok = $platform === 'tiktok'
            ? (bool) preg_match('/(^|\.)tiktok\.com$/', $host)
            : (bool) preg_match('/(^|\.)(facebook\.com|fb\.watch|fb\.com)$/', $host);
        return $ok ? self::clean($url) : null;
    }

    private static function clean(string $url): string {
        $p = parse_url(trim($url));
        $keep = [];
        parse_str($p['query'] ?? '', $q);
        foreach (['v', 'story_fbid', 'id', 'fbid'] as $k) if (isset($q[$k])) $keep[$k] = $q[$k];
        return 'https://' . strtolower($p['host']) . rtrim($p['path'] ?? '', '/') . ($keep ? '?' . http_build_query($keep) : '');
    }

    private static function get(string $url, string $ua): ?string {
        if (!function_exists('curl_init')) return null;
        $ch = curl_init($url);
        curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => true, CURLOPT_MAXREDIRS => 4, CURLOPT_TIMEOUT => 12,
            CURLOPT_USERAGENT => $ua, CURLOPT_HTTPHEADER => ['Accept-Language: id-ID,id;q=0.9,en;q=0.6'], CURLOPT_PROTOCOLS => CURLPROTO_HTTPS, CURLOPT_REDIR_PROTOCOLS => CURLPROTO_HTTPS]);
        $body = curl_exec($ch);
        $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ($body !== false && $code >= 200 && $code < 300) ? (string) $body : null;
    }

    /** Ambil judul, keterangan, gambar sampul. Gagal → array kosong (admin isi manual). */
    public static function fetch(string $url, string $platform): array {
        if ($platform === 'tiktok') {
            $j = json_decode((string) self::get('https://www.tiktok.com/oembed?url=' . rawurlencode($url), 'Mozilla/5.0'), true);
            if (!is_array($j)) return [];
            return ['title' => (string) ($j['title'] ?? ''), 'author' => (string) ($j['author_name'] ?? ''), 'image' => (string) ($j['thumbnail_url'] ?? ''),
                'canonical' => !empty($j['embed_product_id']) && !preg_match('#/video/\d+#', $url) ? (!empty($j['author_url']) ? rtrim((string) $j['author_url'], '/') : 'https://www.tiktok.com/@') . '/video/' . preg_replace('/\D/', '', (string) $j['embed_product_id']) : ''];
        }
        $html = self::get($url, 'facebookexternalhit/1.1 (+http://www.facebook.com/externalhit_uatext.php)');
        if (!$html) return [];
        $og = [];
        if (preg_match_all('/<meta[^>]+property=["\']og:(title|description|image)["\'][^>]+content=["\']([^"\']*)["\']/i', $html, $m, PREG_SET_ORDER)) {
            foreach ($m as $x) $og[strtolower($x[1])] ??= html_entity_decode($x[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        $desc = $og['description'] ?? '';
        $title = $og['title'] ?? '';
        if ($title === '' || preg_match('/^(facebook|log in|masuk)/i', $title)) $title = $desc;
        return ['title' => $title, 'description' => $desc, 'image' => $og['image'] ?? ''];
    }

    /** Unduh gambar sampul ke uploads/news, kembalikan path relatif atau null. */
    public static function saveImage(string $src): ?string {
        if (!preg_match('#^https://#i', $src)) return null;
        $bin = self::get($src, 'Mozilla/5.0');
        if (!$bin || strlen($bin) > 8 * 1024 * 1024) return null;
        $info = @getimagesizefromstring($bin);
        $ext = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2] ?? 0] ?? null;
        if (!$ext) return null;
        $dir = BASE_PATH . '/uploads/news';
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        $name = 'news/' . date('Ymd') . '-' . bin2hex(random_bytes(8)) . '.' . $ext;
        return file_put_contents(BASE_PATH . '/uploads/' . $name, $bin) ? $name : null;
    }

    /** URL iframe resmi untuk menampilkan postingan asli. */
    public static function embedUrl(string $platform, string $url): ?string {
        if ($platform === 'tiktok') {
            return preg_match('#/video/(\d+)#', $url, $m) ? 'https://www.tiktok.com/embed/v2/' . $m[1] : null;
        }
        $isVideo = (bool) preg_match('#/(videos?|reel|watch)/|fb\.watch|[?&]v=#', $url);
        return 'https://www.facebook.com/plugins/' . ($isVideo ? 'video' : 'post') . '.php?href=' . rawurlencode($url) . '&show_text=true&width=500';
    }
}
