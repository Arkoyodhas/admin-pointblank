<?php
/* Pemandangan pedesaan berlapis untuk header halaman. Opsional: $phMood (pagi|siang|senja). */
if (empty($phMood)) {
    $phSeg = strtolower(trim((string) (parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH) ?? '/'), '/'));
    $phBase = trim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    if ($phBase !== '' && str_starts_with($phSeg, $phBase)) $phSeg = trim(substr($phSeg, strlen($phBase)), '/');
    $phSeg = explode('/', $phSeg)[0];
    $phMoods = [
        'layanan' => 'pagi', 'pengaduan' => 'pagi', 'kontak' => 'pagi', 'aplikasi' => 'pagi', 'dokumen' => 'pagi',
        'berita' => 'siang', 'pengumuman' => 'siang', 'agenda' => 'siang', 'galeri' => 'siang', 'statistik' => 'siang', 'umkm' => 'siang', 'potensi' => 'siang',
        'sejarah' => 'senja', 'profil' => 'senja', 'pemerintahan' => 'senja', 'sotk' => 'senja', 'game' => 'senja', 'halaman' => 'senja',
    ];
    $phMood = $phMoods[$phSeg] ?? ['pagi', 'siang', 'senja'][abs(crc32($phSeg)) % 3];
}
$phTree = static fn(int $x, int $y, float $s = 1.0): string =>
    '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $s . ')"><rect x="-2" y="-6" width="4" height="14" rx="1" fill="var(--ph-trunk)"/><circle cx="0" cy="-16" r="13" fill="var(--ph-tree)"/><circle cx="-9" cy="-9" r="9" fill="var(--ph-tree2)"/><circle cx="9" cy="-9" r="9" fill="var(--ph-tree2)"/></g>';
$phHouse = static fn(int $x, int $y, float $s = 1.0, bool $joglo = false): string =>
    '<g transform="translate(' . $x . ' ' . $y . ') scale(' . $s . ')"><rect x="-14" y="-12" width="28" height="13" fill="var(--ph-wall)"/>'
    . ($joglo ? '<polygon points="-24,-11 -11,-26 11,-26 24,-11" fill="var(--ph-roof)"/>' : '<polygon points="-19,-11 0,-25 19,-11" fill="var(--ph-roof)"/>')
    . '<rect class="ph-win" x="-4" y="-8" width="8" height="6" rx="1"/></g>';
?>
<div class="ph-scene" aria-hidden="true" data-ph-scene>
  <div class="ph-sky"></div>
  <div class="ph-sun"></div>
  <div class="ph-clouds" data-depth="0.06">
    <svg class="ph-cloud" viewBox="0 0 200 70" style="--t:14%;--w:170px;--d:220s;--dl:-60s;--o:.8"><path d="M30 55c-16 0-24-9-21-19 3-9 14-12 22-9 3-12 15-20 30-17 9-12 30-14 41-1 14-5 30 4 31 16 13-1 22 7 21 17-1 8-9 13-18 13z"/></svg>
    <svg class="ph-cloud ph-hide-sm" viewBox="0 0 200 70" style="--t:8%;--w:120px;--d:260s;--dl:-170s;--o:.65"><path d="M30 55c-16 0-24-9-21-19 3-9 14-12 22-9 3-12 15-20 30-17 9-12 30-14 41-1 14-5 30 4 31 16 13-1 22 7 21 17-1 8-9 13-18 13z"/></svg>
  </div>
  <svg class="ph-layer" data-depth="0.08" viewBox="0 170 1440 190" preserveAspectRatio="xMidYMax slice">
    <path fill="var(--ph-m1)" d="M0 252C120 230 220 198 330 214c90 14 140-26 230-36 90-9 160 32 260 27 110-7 170-42 270-33 100 9 170 44 350 26V360H0Z"/>
  </svg>
  <svg class="ph-layer" data-depth="0.14" viewBox="0 170 1440 190" preserveAspectRatio="xMidYMax slice">
    <path fill="var(--ph-m2)" d="M0 274c160-28 300-22 430-10 130 12 210-22 350-19 140 3 230 28 370 22 130-6 210-22 290-19V360H0Z"/>
    <?= $phTree(1030, 268, .9) . $phTree(1062, 270, .65) ?>
  </svg>
  <svg class="ph-layer" data-depth="0.2" viewBox="0 170 1440 190" preserveAspectRatio="xMidYMax slice">
    <path fill="var(--ph-f1)" d="M0 298c200-18 380-11 560-5 200 7 380-13 580-8 140 3 240 7 300 5V360H0Z"/>
    <?= $phHouse(860, 297, .8) . $phHouse(898, 298, .7, true) . $phHouse(934, 298, .6) ?>
    <path fill="var(--ph-f2)" d="M0 322c220-11 420-5 640-1 220 4 400-8 600-4 100 2 160 3 200 2V360H0Z"/>
  </svg>
  <div class="ph-veil"></div>
  <div class="ph-fade"></div>
</div>
