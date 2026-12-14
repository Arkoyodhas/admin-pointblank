# LAPORAN AUDIT & PERBAIKAN — Website Desa Sambi
Tanggal: 14 Desember 2026

## A. Dua error utama

| # | Masalah | Penyebab asli (sudah dibuktikan ulang) | Perbaikan |
|---|---------|----------------------------------------|-----------|
| 1 | Login admin: *"Sesi kedaluwarsa atau token tidak valid"* | `.htaccess`, `.user.ini` dan `php.ini` mengunci `session.save_path = /var/cpanel/php/sessions/ea-php83` (folder milik hosting lama). Di hosting baru folder itu tidak ada, jadi sesi tidak pernah tersimpan dan token CSRF selalu dianggap salah. | Baris `session.save_path` dihapus. `index.php` sekarang memeriksa folder sesi; bila tidak bisa ditulis, otomatis pindah ke `storage/sessions` (dilindungi `.htaccess`). Halaman admin dikirim dengan `Cache-Control: no-store` + `X-LiteSpeed-Cache-Control: no-cache` agar form login tidak tersimpan di cache LiteSpeed/CDN. Bila token tetap kedaluwarsa (mis. tab dibiarkan lama), admin tidak melihat layar error lagi, tetapi diarahkan kembali ke form login dengan token baru dan pesan yang ramah. HTTPS di balik Cloudflare/proxy dideteksi dengan benar untuk cookie `secure`. |
| 2 | Paket migrasi: *"SQLSTATE[HY000]: General error: 2006 MySQL server has gone away"* | Pembuatan zip (puluhan MB foto/video) memakan waktu lebih lama dari `wait_timeout` MySQL hosting, sehingga koneksi diputus server. Kueri berikutnya (`log_activity`) gagal, padahal file zip sebenarnya sudah jadi. Selain itu satu tabel dibaca utuh dalam satu kueri. | Fungsi `db_*` sekarang otomatis menyambung ulang dan mengulang kueri sekali bila koneksi terputus (2006/2013). Selama pembuatan paket, `wait_timeout` sesi dinaikkan. Data dibaca per 500 baris (keyset), dan setiap INSERT dibatasi sekitar 900 KB agar aman saat diimpor di phpMyAdmin hosting tujuan. File media disimpan tanpa kompresi ulang, sehingga zip jauh lebih cepat. Bila tetap gagal, pesan error menjelaskan penyebabnya dengan bahasa yang jelas. Bug tambahan: dump menulis `time_zone='+00:00'` sehingga kolom TIMESTAMP bergeser 7 jam saat diimpor. Sekarang dump memakai zona waktu aplikasi. |

## B. Temuan keamanan

| # | Tingkat | Temuan | Status |
|---|---------|--------|--------|
| 1 | TINGGI | **Pemalsuan IP lewat header `X-Forwarded-For` / `CF-Connecting-IP`.** Siapa pun bisa mengirim header palsu untuk melewati blokir IP, batas percobaan login/OTP, dan memalsukan log. | DIPERBAIKI. Header proxy hanya dipercaya bila datang dari Cloudflare, jaringan lokal, atau `trusted_proxies` di config (`Visitor::ip`, `client_ip`). |
| 2 | TINGGI | **Batas percobaan login hanya per sesi.** Penyerang cukup membuang cookie untuk mencoba password tanpa batas di banyak akun. | DIPERBAIKI. Ditambah batas per IP yang persisten: 20 login gagal per 15 menit. Penguncian per akun yang lama tetap berlaku. Brute-force juga tampil di Pusat Komando dan dikirim ke WhatsApp. |
| 3 | SEDANG | **Pesan flash dicetak sebagai HTML mentah** (admin, login, publik). Pesan error yang memuat input/nama file bisa menyisipkan skrip (XSS). | DIPERBAIKI. Semua flash disaring `Security::cleanHtml` (tag aman seperti `<strong>` tetap tampil). |
| 4 | SEDANG | **SVG berbahaya** bisa lolos filter lewat `<animate>`/`<set>` (XSS tersimpan saat file SVG dibuka langsung). | DIPERBAIKI. Filter diperketat, dan `uploads/.htaccess` mengirim CSP `sandbox` untuk file svg/html/xml. |
| 5 | SEDANG | **File info terbuka untuk publik**: `MULAI-DISINI.txt` (memuat username admin), `design_guidelines.json`, `.ruff_cache/`, `tools/`. | DIPERBAIKI. Diblokir di `.htaccess`. |
| 6 | SEDANG | **Halaman admin/login bisa ter-cache** di server LiteSpeed/CDN (token basi, data admin bocor ke cache). | DIPERBAIKI. Semua `/admin` dikirim dengan header no-store. |
| 7 | RENDAH | **Logout lewat GET tanpa token.** Situs lain bisa memaksa admin keluar (CSRF logout). | DIPERBAIKI. Logout wajib membawa token sesi. |
| 8 | RENDAH | **Detail error database** (pesan SQL + lokasi file) tampil untuk semua admin yang login. | DIPERBAIKI. Detail hanya tampil untuk Super Admin. |
| 9 | RENDAH | **Header keamanan kurang**: belum ada HSTS dan CSP dasar. | DIPERBAIKI. `Strict-Transport-Security` (saat HTTPS), CSP `frame-ancestors/base-uri/object-src`. `X-Powered-By` dihapus. |
| 10 | RENDAH | Token CSRF tidak diganti setelah login. Cookie "ingat saya" dihapus tanpa atribut `secure/httponly`. | DIPERBAIKI. |
| 11 | RENDAH | Autoload kelas menerima nama tanpa validasi. | DIPERBAIKI. Hanya huruf/angka/garis bawah. |

### Sudah aman (tidak perlu diubah)
- SQL injection: semua kueri memakai prepared statement. Nama kolom/tabel berasal dari konfigurasi internal.
- Upload: ekstensi dan MIME diperiksa, nama file acak, PHP dimatikan di `uploads/`, dan folder `protected/` diblokir.
- Kata sandi: bcrypt (`password_hash`). Reset memakai OTP sekali pakai dengan batas percobaan. Token "ingat saya" disimpan sebagai hash.
- Halaman admin mengecek izin per modul. Super Admin dicek di setiap controller sistem.
- Ekstrak zip pada "Update Kode" sudah menolak path `..` (zip-slip).

### Saran (butuh tindakan Anda)
1. **Ganti token Fonnte.** Token tersimpan di tabel `site_settings` dan ikut masuk ke `database.sql` paket migrasi. Jangan bagikan file paket migrasi ke orang lain.
2. Ganti password akun admin bila file paket migrasi pernah dikirim lewat chat atau email.
3. Nyalakan cron Pusat Komando (lihat PANDUAN-PEMASANGAN).

## C. Fitur baru: Pusat Komando (Super Admin)
Menu: **Administrator → Pusat Komando** (`/admin/komando`)
- Skor keamanan 0–100 dengan pangkat (LEGENDA/ELITE/VETERAN/PRAJURIT/DARURAT) dan daftar hal yang perlu dibenahi.
- Radar server: status website (HTTP + waktu respons), database, disk, beban CPU, PHP, dan grafik riwayat respons.
- Kill feed ancaman: brute-force login, pemindai celah/SQLi/XSS/path traversal (dicatat otomatis dari URL mencurigakan), dan flood dari satu IP. Ada tombol **BLOKIR / BUKA**.
- Misi harian: agenda hari ini (dari menu Agenda), tugas menunggu (surat baru/diproses, pengaduan, live chat), dan agenda 7 hari ke depan.
- Laporan cuaca hari ini dan besok (Open-Meteo, gratis tanpa API key). Kota bisa diatur.
- Target dipantau: tambah alamat lain (http/https publik). Target bisa dijeda atau dihapus, dan uptime 24 jam ditampilkan.
- Log aktivitas admin terbaru, serta status backup/paket migrasi/cron/WhatsApp.
- WhatsApp (Fonnte yang sudah ada): ringkasan harian pada jam pilihan Anda, peringatan website/target down dan pulih, ancaman, serta disk >95%. Ada jeda anti-spam, tombol **KIRIM TES**, dan tombol **KIRIM RINGKASAN**.
