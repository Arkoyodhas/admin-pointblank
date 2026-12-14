# Perbaikan November 2026

## 1. Error 502 saat menghubungkan Instagram
Penyebab: setiap panggilan ke Instagram boleh menunggu sampai 45 detik, dan halaman Ringkasan
memanggil 3 kali berturut-turut (bisa lebih dari 2 menit). Batas hosting hanya 60 detik, jadi
server memutus proses dan muncul "502 Bad Gateway". Hasil yang gagal juga tidak disimpan, jadi
setiap buka halaman prosesnya diulang lagi.

Perbaikan (core/Instagram.php, controllers/admin/InstagramController.php, views/admin/instagram.php):
- Batas waktu dibuat ketat (sambung 6 detik, total 15 detik). Jika Instagram tidak merespons,
  panggilan berikutnya ditahan selama 2 menit, jadi website tetap cepat.
- Token & ID diuji dulu sebelum disimpan. Jika gagal, koneksi lama tidak berubah.
- Pesan kesalahan jelas dalam Bahasa Indonesia: token salah, token kedaluwarsa, ID tidak cocok,
  izin kurang, batas permintaan, Instagram tidak bisa dihubungi, cURL belum aktif.
- Token Instagram Login (diawali IGAA) otomatis memakai graph.instagram.com. ID boleh dikosongkan
  karena akan dicari otomatis.
- Jika yang diisi ID Halaman Facebook, ID akun Instagram Bisnis dicari dan dipakai otomatis.
- Versi Graph API diubah ke v24.0.

## 2. Mode gelap admin
- File baru assets/css/admin-dark.css, dengan tombol bulan/matahari di bagian atas admin.
- Pertama kali dibuka, tema mengikuti pengaturan perangkat. Setelah tombol ditekan, pilihan
  disimpan di browser.
- Website publik tidak berubah.
