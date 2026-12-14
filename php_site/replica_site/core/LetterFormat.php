<?php

/** Format tampilan surat layanan: kop, huruf, kertas, margin, dan blok tanda tangan. */
class LetterFormat {
    public const FONTS = ['times' => ["'Times New Roman', Times, serif", 'Times New Roman'], 'bookman' => ["'Bookman Old Style', 'Book Antiqua', serif", 'Bookman Old Style'],
        'cambria' => ["Cambria, Georgia, serif", 'Cambria'], 'arial' => ["Arial, Helvetica, sans-serif", 'Arial'], 'calibri' => ["Calibri, Carlito, 'Segoe UI', sans-serif", 'Calibri']];
    public const PAPERS = ['A4' => ['210mm 297mm', 'A4 (21 × 29,7 cm)'], 'F4' => ['215mm 330mm', 'F4 / Folio (21,5 × 33 cm)'], 'Letter' => ['216mm 279mm', 'Letter (21,6 × 27,9 cm)']];
    public const LINES = ['double' => 'Garis ganda', 'thickthin' => 'Tebal + tipis', 'single' => 'Garis tunggal', 'none' => 'Tanpa garis'];
    public const LOGO_POS = ['left' => 'Logo di kiri', 'right' => 'Logo di kanan', 'both' => 'Dua logo kiri & kanan', 'none' => 'Tanpa logo'];
    public const ALIGN = ['right' => 'Kanan', 'center' => 'Tengah', 'left' => 'Kiri'];

    /** Penimpaan format aktif (format khusus satu jenis layanan); null = format umum. */
    public static ?array $override = null;

    public static function opt(string $k, string $d = '') {
        if (self::$override !== null && array_key_exists($k, self::$override)) return self::$override[$k];
        return setting($k, $d);
    }

    /** Data format khusus layanan: [mode, json, body]. */
    public static function serviceFormat(int $serviceId): ?array {
        if ($serviceId < 1) return null;
        self::ensureServiceColumns();
        $s = db_row("SELECT id, name, fmt_mode, fmt_json, fmt_body FROM services WHERE id = ?", [$serviceId]);
        if (!$s) return null;
        $s['settings'] = json_decode((string) $s['fmt_json'], true) ?: [];
        return $s;
    }

    /** Aktifkan format khusus layanan (bila dipakai) untuk sisa request ini, lalu kembalikan format. */
    public static function forService(int $serviceId): array {
        $s = self::serviceFormat($serviceId);
        self::$override = ($s && $s['fmt_mode'] === 'khusus' && $s['settings']) ? $s['settings'] : null;
        return self::get();
    }

    /** Isi surat hasil tempel Word milik layanan (berisi kode isian), atau ''. */
    public static function serviceBody(int $serviceId): string {
        $s = self::serviceFormat($serviceId);
        return $s && $s['fmt_mode'] === 'khusus' ? self::sanitizeBody((string) $s['fmt_body']) : '';
    }

    public static function ensureServiceColumns(): void {
        static $done = false;
        if ($done || Cache::get('schema:services_fmt:v2') === true) { $done = true; return; }
        $cols = array_column(db_all("SHOW COLUMNS FROM services"), 'Field');
        $add = ['fmt_mode' => "VARCHAR(10) NOT NULL DEFAULT 'default'", 'fmt_json' => 'MEDIUMTEXT NULL', 'fmt_body' => 'MEDIUMTEXT NULL'];
        foreach ($add as $c => $def) if (!in_array($c, $cols, true)) db_exec("ALTER TABLE services ADD COLUMN `$c` $def");
        Cache::put('schema:services_fmt:v2', true, 86400);
        $done = true;
    }

    public static function get(): array {
        $v = static fn(string $k, string $d): string => ($x = (string) self::opt($k, $d)) === '-' ? '' : $x;
        $kab = setting('kabupaten');
        return [
            'kop1' => $v('kop_line1', 'PEMERINTAH ' . mb_strtoupper((string) $kab)),
            'kop2' => $v('kop_line2', mb_strtoupper((string) setting('kecamatan'))),
            'kop3' => $v('kop_line3', mb_strtoupper((string) setting('village_name'))),
            'kop4' => $v('kop_line4', trim(setting('address') . ' · Telp: ' . setting('phone') . ' · Email: ' . setting('email'))),
            'font' => isset(self::FONTS[self::opt('letter_font')]) ? self::opt('letter_font') : 'times',
            'kop_mode' => self::opt('kop_mode') === 'html' && self::opt('kop_html') ? 'html' : 'lines',
            'kop_html' => (string) self::opt('kop_html'),
            'kop_font' => isset(self::FONTS[self::opt('kop_font')]) ? self::opt('kop_font') : 'same',
            'k1' => max(8, min(24, (int) $v('kop_size1', '13'))),
            'k2' => max(8, min(24, (int) $v('kop_size2', '13'))),
            'k3' => max(8, min(28, (int) $v('kop_size3', '16'))),
            'k4' => max(7, min(16, (int) $v('kop_size4', '9'))),
            'size' => max(10, min(14, (int) $v('letter_font_size', '12'))),
            'paper' => isset(self::PAPERS[self::opt('letter_paper')]) ? self::opt('letter_paper') : 'A4',
            'mt' => max(5, min(40, (int) $v('letter_margin_top', '15'))),
            'ms' => max(10, min(40, (int) $v('letter_margin_side', '25'))),
            'mb' => max(5, min(40, (int) $v('letter_margin_bottom', '15'))),
            'line' => isset(self::LINES[self::opt('kop_line_style')]) ? self::opt('kop_line_style') : 'double',
            'logo_pos' => isset(self::LOGO_POS[self::opt('logo_position')]) ? self::opt('logo_position') : 'left',
            'logo_h' => max(50, min(120, (int) $v('logo_height', '80'))),
            'align' => isset(self::ALIGN[self::opt('sign_align')]) ? self::opt('sign_align') : 'right',
            'place_date' => $v('sign_place_date', '1') === '1',
            'place' => $v('sign_place', (string) setting('village_name')),
            'sign_label' => $v('sign_label', 'Kepala ' . setting('village_name') . ','),
            'know' => $v('sign_know', '0') === '1',
            'know_label' => $v('sign_know_label', 'Mengetahui,' . "\n" . 'Camat ' . preg_replace('/^kecamatan\s+/i', '', (string) setting('kecamatan'))),
            'know_name' => $v('sign_know_name', ''),
            'tte_x' => max(-250, min(250, (int) $v('tte_x', '0'))),
            'tte_y' => max(-40, min(160, (int) $v('tte_y', '0'))),
            'tte_w' => max(300, min(560, (int) $v('tte_width', '380'))),
            'tte_qr' => max(70, min(140, (int) $v('tte_qr', '96'))),
            'tte_border' => $v('tte_border', '1') === '1',
        ];
    }

    public const KOP_TAGS = ['p', 'div', 'span', 'b', 'strong', 'i', 'em', 'u', 'br', 'sup', 'sub', 'font'];
    private const KOP_PROPS = ['font-family', 'font-size', 'font-weight', 'font-style', 'text-decoration', 'text-align', 'letter-spacing', 'line-height', 'margin-top', 'margin-bottom', 'text-transform', 'word-spacing'];

    public const BODY_TAGS = ['p', 'div', 'span', 'b', 'strong', 'i', 'em', 'u', 'br', 'sup', 'sub', 'font', 'table', 'thead', 'tbody', 'tr', 'td', 'th', 'ul', 'ol', 'li'];
    private const BODY_PROPS = ['width', 'padding-left', 'padding-right', 'vertical-align', 'text-indent', 'margin-left', 'border-collapse'];

    public static function sanitizeBody(string $html): string {
        return self::sanitizeHtml($html, self::BODY_TAGS, array_merge(self::KOP_PROPS, self::BODY_PROPS), 200000);
    }

    /** Bersihkan HTML kop hasil tempel dari Word: hanya tag & gaya huruf yang aman. */
    public static function sanitizeKop(string $html): string {
        return self::sanitizeHtml($html, self::KOP_TAGS, self::KOP_PROPS, 30000);
    }

    private static function sanitizeHtml(string $html, array $tags, array $props, int $max): string {
        $html = mb_substr($html, 0, $max);
        $html = preg_replace(['#<!--.*?-->#s', '#<!\[[^\]]*\]>#', '#<(style|script|xml|head|title|meta|link|iframe|object|svg|math|template)\b[^>]*>.*?</\1\s*>#is', '#<(meta|link|img|input)\b[^>]*>#i'], '', $html) ?? '';
        $html = preg_replace_callback('#<(/?)([a-zA-Z][a-zA-Z0-9:]*)([^>]*)>#', static function (array $m) use ($tags, $props): string {
            $tag = strtolower($m[2]);
            if (!in_array($tag, $tags, true)) return '';
            if ($tag === 'font') $tag = 'span';
            if ($m[1] === '/') return $tag === 'br' ? '' : "</{$tag}>";
            if ($tag === 'br') return '<br>';
            $style = [];
            if (preg_match('#\bstyle\s*=\s*("([^"]*)"|\'([^\']*)\')#i', $m[3], $s)) {
                foreach (explode(';', html_entity_decode($s[2] !== '' ? $s[2] : ($s[3] ?? ''), ENT_QUOTES)) as $decl) {
                    [$p, $v] = array_map('trim', explode(':', $decl, 2) + [1 => '']);
                    $p = strtolower($p);
                    if (in_array($p, $props, true) && $v !== '' && preg_match('/^[#\w\s,.\'"%-]+$/u', $v) && !preg_match('/expression|url|javascript/i', $v)) $style[] = "{$p}:{$v}";
                }
            }
            if (preg_match('#\balign\s*=\s*["\']?(left|right|center|justify)#i', $m[3], $a)) $style[] = 'text-align:' . strtolower($a[1]);
            if (preg_match('#\bface\s*=\s*["\']([^"\']+)#i', $m[3], $fc) && preg_match('/^[\w\s,-]+$/', $fc[1])) $style[] = 'font-family:' . $fc[1];
            $span = in_array($tag, ['td', 'th'], true) && preg_match_all('#\b(colspan|rowspan)\s*=\s*["\']?(\d{1,2})#i', $m[3], $sp, PREG_SET_ORDER)
                ? implode('', array_map(static fn($x) => ' ' . strtolower($x[1]) . '="' . (int) $x[2] . '"', $sp)) : '';
            $style = array_values(array_filter($style));
            return '<' . $tag . $span . ($style ? ' style="' . htmlspecialchars(implode(';', $style), ENT_QUOTES) . '"' : '') . '>';
        }, $html) ?? '';
        $html = preg_replace('#<(p|div|span)[^>]*>(\s|&nbsp;)*</\1>\s*$#i', '', trim($html)) ?? '';
        return trim($html);
    }

    public static function logos(): array {
        $main = self::opt('letter_logo') ?: setting('logo');
        $second = self::opt('letter_logo2') ?: $main;
        return [$main ? upload_url($main) : '', $second ? upload_url($second) : ''];
    }

    /** CSS cetak berdasarkan pengaturan (dipakai surat cetak & pratinjau). */
    public static function css(array $f, string $scope = 'body'): string {
        $border = ['double' => 'border-bottom:4px double #000', 'thickthin' => 'border-bottom:3px solid #000;box-shadow:0 3px 0 -2px #fff,0 4px 0 -2px #000', 'single' => 'border-bottom:1.5px solid #000', 'none' => 'border-bottom:0'][$f['line']];
        $justify = ['right' => 'margin-left:auto', 'center' => 'margin-left:auto;margin-right:auto', 'left' => 'margin-right:auto'][$f['align']];
        return "{$scope}{font-family:" . self::FONTS[$f['font']][0] . ";font-size:{$f['size']}pt}
{$scope} .kop{{$border};padding-bottom:10px}
{$scope} .kop img{height:{$f['logo_h']}px}
{$scope} .kop .teks{font-family:" . ($f['kop_font'] === 'same' ? 'inherit' : self::FONTS[$f['kop_font']][0]) . "}
{$scope} .kop .kl1{font-size:{$f['k1']}pt}{$scope} .kop .kl2{font-size:{$f['k2']}pt}{$scope} .kop .kl3{font-size:{$f['k3']}pt}{$scope} .kop .kl4{font-size:{$f['k4']}pt}
{$scope} .sign-row{display:flex;gap:30px;justify-content:space-between;align-items:flex-start}
{$scope} .sign-main{{$justify}}
{$scope} .tte{width:{$f['tte_w']}px;transform:translateX({$f['tte_x']}px);margin-top:{$f['tte_y']}px;" . ($f['tte_border'] ? '' : 'border-color:transparent;') . "}
{$scope} .tte .tte-qr,{$scope} .tte .tte-qr img{width:{$f['tte_qr']}px;height:{$f['tte_qr']}px}";
    }

    public static function today(): string {
        return tgl_id(date('Y-m-d'));
    }
}
