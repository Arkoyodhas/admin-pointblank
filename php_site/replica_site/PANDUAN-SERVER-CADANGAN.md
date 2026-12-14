# PANDUAN SERVER CADANGAN (Shared Hosting ⇄ VPS Debian 12 + 1Panel)

```
            PENGUNJUNG
                │
          ┌─────▼─────┐   pengalihan otomatis ±1–2 menit
          │ CLOUDFLARE│ ──────────────────────────────┐
          └─────┬─────┘                               │
     normal     │                         saat down   │
          ┌─────▼──────────┐   sinkron tiap 5 mnt  ┌──▼─────────────┐
          │ MARKAS UTAMA   │ ────────────────────▶ │ MARKAS CADANGAN│
          │ shared hosting │ ◀──────────────────── │ VPS 1Panel     │
          └────────────────┘   salin balik data    └────────────────┘
                                                   (penjaga cek tiap menit)
```

Siapkan sebelum mulai (±45 menit):
- Akun Cloudflare (gratis)
- Akses cPanel shared hosting
- VPS Debian 12 dengan 1Panel
- Domain VPS (dari domainmurah.net) yang sudah diarahkan ke IP VPS

---

## LANGKAH 1 — Pindahkan DNS domain utama ke Cloudflare
1. Masuk ke https://dash.cloudflare.com, pilih **Add a domain**, ketik domain desa (mis. `sambi.desa.id`), lalu pilih paket **Free**.
2. Cloudflare menyalin record DNS lama. Pastikan record **A** untuk `@` dan `www` mengarah ke **IP shared hosting**, dan **awan oranye (Proxied) AKTIF**.
   - Record MX/email dibiarkan apa adanya (awan abu-abu).
3. Cloudflare memberi 2 nameserver (mis. `xxx.ns.cloudflare.com`). Ganti nameserver domain di tempat Anda membeli domain (PANDI/registrar) dengan 2 nameserver ini.
4. Tunggu sampai status domain di Cloudflare menjadi **Active** (5 menit sampai 24 jam).
5. Buka **SSL/TLS → Overview** dan pilih mode **Full**. Jangan pilih *Flexible*, karena login admin bisa bermasalah.
6. Buka **My Profile → API Tokens → Create Token**, pilih template **Edit zone DNS**, lalu pada Zone Resources pilih domain desa. Buat token, kemudian **salin token**.

## LANGKAH 2 — Siapkan server utama (shared hosting)
1. Upload kode terbaru (zip patch/kode lengkap) ke `public_html`.
2. Login sebagai Super Admin, lalu buka **Administrator → Server Cadangan**.
3. Di panel **SAMBUNGAN SERVER**:
   - Isi **Alamat VPS**, mis. `https://cadangan-sambi.my.id`.
   - Isi **IP shared hosting** (cPanel → *Shared IP Address*) dan **IP VPS**.
   - Tekan **SIMPAN**, lalu **SALIN KUNCI RAHASIA** yang muncul. Kunci hanya tampil sekali.
4. Di panel **ATURAN FAILOVER**:
   - Tempel **Token Cloudflare**.
   - Isi **PIN WhatsApp** (4–8 angka), lalu periksa jeda sinkron (default 5 menit).
   - Tekan **SIMPAN ATURAN**, lalu tekan **CEK CLOUDFLARE**. Record domain harus muncul.

## LANGKAH 3 — Siapkan VPS dengan 1Panel
1. 1Panel → **App Store**: pasang **OpenResty** dan **MariaDB** (disarankan MariaDB agar sama dengan cPanel).
2. 1Panel → **Database → MySQL → Create**: buat database, user, dan password. Catat semuanya.
   - Buka **Setting/Port** database dan pastikan port 3306 terbuka untuk `127.0.0.1` (dipakai cron).
3. 1Panel → **Website → Runtime → PHP**: buat runtime **PHP 8.2/8.3** dengan ekstensi `pdo_mysql, mysqli, gd, zip, curl, mbstring, openssl, intl`.
4. 1Panel → **Website → Create → Runtime** dengan domain = **domain VPS** dan runtime PHP dari langkah 3.
   - Di **Rewrite**, pilih aturan kosong lalu isi:
     ```
     location / { try_files $uri $uri/ /index.php?$query_string; }
     location ~ ^/(config|core|controllers|views|database|tools|storage)/ { deny all; }
     location ~* /uploads/.*\.php$ { deny all; }
     ```
   - Di **HTTPS**, aktifkan Let's Encrypt untuk domain VPS.
   - Agar domain UTAMA juga bisa dilayani VPS saat failover:
     - Tambahkan domain utama + www sebagai **alias/domain tambahan** situs yang sama.
     - Untuk sertifikatnya, pasang **Cloudflare Origin Certificate** (Cloudflare → SSL/TLS → Origin Server → Create Certificate), lalu tempel di 1Panel → Website → HTTPS → *Import*.
5. Upload zip **kode lengkap** ke folder situs (1Panel → Website → klik folder situs → Upload → Extract). Folder berisi `index.php`.
6. Buka terminal VPS (SSH atau 1Panel → Host → Terminal) sebagai root, lalu jalankan:
   ```
   bash /opt/1panel/apps/openresty/openresty/www/sites/DOMAIN-VPS/index/tools/vps-install.sh
   ```
   Jawab pertanyaannya: data database, alamat/IP server utama, alamat/IP VPS, dan **kunci rahasia** dari Langkah 2.
   - Skrip menulis `config.php`, menghubungkan VPS ke server utama, menjalankan **sinkron pertama**, lalu memasang cron tiap menit.
7. Samakan `app_key` dan `face_encryption_key` di `config/config.php` VPS dengan milik server utama.

## LANGKAH 4 — WhatsApp (perintah & peringatan)
1. Dasbor Fonnte → **Device → Edit → Webhook**: isi URL yang tampil di panel *Perintah WhatsApp*, yaitu `https://DOMAIN-UTAMA/api/wa-webhook?key=...`.
2. Dari nomor Super Admin (nomor di Pusat Komando → Pengaturan), kirim **BANTUAN**. Balasan berisi daftar perintah.

| Perintah | Fungsi |
|---|---|
| `STATUS` | Kondisi kedua server, server yang melayani, dan sinkron terakhir |
| `SINKRON` | Sinkron data sekarang |
| `PINDAH VPS 1234` | Alihkan pengunjung ke VPS (1234 = PIN Anda) |
| `PINDAH UTAMA 1234` | Salin balik data, lalu kembali ke server utama |
| `LOG` | 5 error terakhir |

## LANGKAH 5 — Uji coba
1. Di panel Server Cadangan tekan **UJI COBA FAILOVER**. Semua baris harus ✔. DNS **tidak** diubah.
2. Tekan **SINKRON SEKARANG** dan pastikan "DATA VPS TERTINGGAL" kurang dari jeda sinkron.
3. (Opsional, malam hari) Tekan **PINDAH KE VPS** dan buka website.
   - Banner merah "MODE CADANGAN" muncul untuk admin.
   - Tekan **KEMBALI KE UTAMA** untuk kembali.

## Cara kerja otomatis
- **Normal**: VPS mengambil perubahan database (hanya bagian yang berubah) serta kode dan file baru dari server utama sesuai jeda.
- **Utama down**: setelah 3 kali gagal dicek (±3 menit), domain dialihkan ke VPS, dan WA "🚨 PINDAH KE VPS" dikirim.
  - ID data baru di VPS dinaikkan 100.000 agar tidak bentrok dengan data utama.
- **Utama pulih**: setelah stabil 10 menit, data baru di VPS disalin balik (pengaduan, permohonan, chat, upload, log admin, dll.).
  - Domain lalu dikembalikan ke server utama, dan WA "✅ KEMBALI KE UTAMA" dikirim.
  - Bila data yang sama diubah di kedua server, data dengan waktu ubah terbaru yang dipakai dan bentrokan dicatat di *Log Pertempuran*.
- **SSL & domain**: WA dikirim 30, 7, dan 1 hari sebelum masa aktif habis. Bila tanggal domain tidak terbaca otomatis, isi manual di Aturan Failover.

## Catatan penting
- Selama mode cadangan, admin harus login ulang di VPS karena sesi login tidak ikut disalin.
- Saat normal, perubahan yang dibuat langsung di VPS akan tertimpa sinkron. Kelola website lewat server utama.
- Penghapusan data selama mode cadangan tidak disalin balik (data tambahan/ubahan saja).
- Pengaturan Server Cadangan diubah di server utama dan sampai ke VPS pada sinkron berikutnya.
- Bila tidak memakai Cloudflare, isi `'dns_mode' => 'manual'` di `storage/replika/node.php` VPS. Failover tetap berjalan, tetapi DNS harus diubah manual (WA memberi tahu).
- Log cron VPS: `/var/log/desa-replika.log`. Uji manual: `php tools/replika-cron.php --test`.
