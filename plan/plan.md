# Server Cadangan Otomatis (Shared Hosting ⇄ VPS) + Alat Kelola Server untuk Admin

VPS Debian 12 (1Panel) menjadi cermin website desa: kode, file, dan database disamakan otomatis setiap beberapa menit. Bila shared hosting down, pengunjung dialihkan ke VPS. Setelah pulih, data yang masuk selama gangguan disalin balik, lalu pengunjung dikembalikan ke shared hosting.
Semua dipantau dan dikendalikan dari Pusat Komando dan WhatsApp (Fonnte).

## Untuk siapa
- **Super Admin**: memantau kedua server, menerima peringatan, dan memindahkan server secara manual bila perlu.
- **Warga/pengunjung**: website tetap bisa dibuka dan formulir tetap bisa dikirim saat shared hosting bermasalah.

## Fitur inti dan pengalaman
1. **Sinkron otomatis shared hosting → VPS**
   - Database, kode program, dan file upload disamakan setiap 5 menit. Jeda bisa diatur di dasbor (1–60 menit).
   - Hanya bagian yang berubah yang dikirim, sehingga ringan bagi shared hosting.
   - Pengiriman dilindungi kunci rahasia dan tanda tangan digital, sehingga hanya VPS Anda yang bisa mengambil data.
2. **Pindah otomatis saat down (failover)**
   - Penjaga di VPS mengecek website utama setiap menit, termasuk koneksi database.
   - Setelah 3 kali gagal berturut-turut (±3 menit), domain dialihkan ke VPS. Website berjalan dalam "mode cadangan" dengan banner kecil untuk admin, dan peringatan dikirim ke WA.
3. **Kembali otomatis + salin balik data (failback)**
   - Bila shared hosting stabil selama 10 menit (bisa diatur), data yang dibuat di VPS selama gangguan dikirim balik: pengaduan, permohonan surat, chat, upload, dan aktivitas admin.
   - Setelah salin balik terverifikasi, domain dikembalikan ke shared hosting dan WA "PULIH" dikirim.
   - Bila ada data yang bentrok, data terbaru yang dipakai, dan bentrokan dicatat di riwayat.
4. **Panel status kedua server** (di Pusat Komando): status aktif/down, server mana yang sedang melayani pengunjung, CPU/RAM/disk VPS, ukuran database, waktu respons, dan keterlambatan sinkron ("data VPS tertinggal X menit").
5. **Riwayat sinkron & perpindahan**: kapan sinkron berhasil/gagal, jumlah data yang disalin, kapan pindah ke VPS, kapan kembali, dan berapa lama gangguan.
6. **Peringatan SSL & domain**: WA 30, 7, dan 1 hari sebelum sertifikat HTTPS atau masa aktif domain habis, untuk domain utama dan domain VPS.
7. **Perintah lewat WhatsApp** (hanya dari nomor Super Admin terdaftar, ditambah PIN):
   - `STATUS`: kondisi kedua server, server yang sedang aktif, dan sinkron terakhir.
   - `SINKRON`: sinkronkan sekarang.
   - `PINDAH VPS <PIN>` / `PINDAH UTAMA <PIN>`: pindah server secara manual.
   - `LOG`: 5 error terakhir.
   - `BANTUAN`: daftar perintah.
8. **Penampil log error**: error PHP dan server dari kedua server, bisa difilter dan dicari, dengan tombol "Bersihkan". Error yang sama dikelompokkan.
9. **Rekomendasi tambahan (ikut dibuat)**
   - **Tombol pindah manual** di dasbor (pindah ke VPS / kembali ke utama) dengan konfirmasi.
   - **Uji coba failover**: simulasi down tanpa mematikan hosting, untuk memastikan semuanya berjalan.
   - **Backup harian di VPS**: salinan database 7 hari terakhir, bisa diunduh atau dipulihkan.
   - **Mode perawatan sekali klik**: menampilkan halaman "sedang perbaikan" untuk warga, sementara admin tetap bisa masuk.
   - **Skrip pemasang VPS** untuk Debian 12 + 1Panel beserta panduan bergambar langkah demi langkah.

## Alur pengguna
1. Super Admin mengikuti panduan: memindahkan pengelolaan DNS domain desa ke Cloudflare (gratis), lalu memasang website cadangan di VPS lewat 1Panel dan skrip pemasang.
2. Di Pusat Komando → Server Cadangan: mengisi alamat VPS, token Cloudflare, jeda sinkron, dan PIN WhatsApp, lalu menekan "Uji Koneksi" dan "Sinkron Pertama".
3. Sistem berjalan sendiri: sinkron tiap 5 menit dan pengecekan tiap menit.
4. Saat shared hosting down: WA "🚨 DOWN – pindah ke VPS" → website tetap jalan di VPS → hosting pulih → data disalin balik → WA "✅ kembali ke utama".
5. Kapan saja admin bisa mengetik `STATUS` di WA atau membuka panel untuk melihat kondisi.

## Nuansa UI/UX
- Melanjutkan gaya HUD game taktis Pusat Komando: dua "markas" (UTAMA dan CADANGAN) ditampilkan berdampingan, dihubungkan garis sinkron beranimasi, dan markas yang sedang melayani pengunjung menyala.
- Riwayat perpindahan ditampilkan seperti "log pertempuran". Penampil log error bergaya terminal gelap.
- Rapi di HP dengan tombol besar untuk tindakan penting.

## Tahapan implementasi
- **Fase 1 (MVP, dikerjakan sekarang)**: sinkron otomatis (jeda bisa diatur), failover dan failback otomatis lewat Cloudflare dengan salin balik data, panel status kedua server, riwayat sinkron & perpindahan, peringatan SSL & domain, perintah WhatsApp, penampil log error, tombol pindah manual, uji coba failover, skrip pemasang VPS, serta panduan Cloudflare dan 1Panel. Diserahkan sebagai zip kode + SQL struktur tambahan (tanpa mengubah data).
- **Fase 2**: backup harian di VPS dengan pemulihan sekali klik, mode perawatan, dan laporan mingguan kesehatan server ke WA.
- **Fase 3**: lebih dari satu server cadangan, sinkron dua arah penuh (kedua server aktif bersamaan), dan grafik riwayat beban server.

## Asumsi
- **DNS domain utama dipindah ke Cloudflare (gratis).** DNS yang sekarang berada di cPanel shared hosting ikut mati saat hosting down, jadi pengalihan otomatis tidak mungkin dilakukan dari sana. Pendaftaran domain tetap di tempat sekarang; yang diganti hanya nameserver. Domain VPS di domainmurah.net tetap dipakai sebagai alamat langsung VPS dan sebagai cadangan darurat. Token API Cloudflare (izin edit DNS) diminta saat pemasangan.
- Pengalihan memakai mode proxy Cloudflare, sehingga perpindahan berlaku dalam ±1–2 menit tanpa menunggu cache DNS.
- Penjaga dan pengalih berjalan di VPS (cron 1Panel), karena shared hosting yang down tidak bisa mengalihkan dirinya sendiri.
- Sinkron memakai jalur aman lewat website itu sendiri (HTTPS + kunci rahasia), sehingga tidak butuh SSH atau Remote MySQL di shared hosting.
- Selama mode cadangan, data baru di VPS dianggap paling benar. Data shared hosting yang tidak tersinkron sebelum down (maksimal sesuai jeda sinkron) digabung saat failback, bukan ditimpa.
- VPS memakai PHP 8.x dan MariaDB/MySQL dari 1Panel. Kode di VPS identik dengan shared hosting, kecuali `config.php` masing-masing server.
- Perintah WhatsApp memakai webhook Fonnte yang sudah ada. Fitur ini membutuhkan pengaturan URL webhook di dasbor Fonnte (panduan disertakan).
- Pengecekan masa aktif domain memakai data WHOIS/RDAP publik. Bila registrar tidak menyediakannya, tanggal bisa diisi manual.
- Semua perubahan database hanya berupa penambahan tabel/kolom baru (aman untuk database desa lain).
- Hanya Super Admin yang dapat membuka dan mengendalikan fitur ini.
