-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 30 Nov 2026 pada 14.37
-- Versi server: 10.11.19-MariaDB-cll-lve-log
-- Versi PHP: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `sambimyi_desa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `module` varchar(80) DEFAULT NULL,
  `description` varchar(500) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, NULL, 'ss_notified', 'screenshot', 'Notif WA dikirim untuk IP 103.172.70.33', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 04:03:44'),
(2, NULL, 'login_gagal', 'auth', 'Gagal login: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 04:04:36'),
(3, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 12:41:59'),
(4, 1, 'edit', 'akun', 'Update profil/password akun sendiri', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 12:42:32'),
(5, 1, 'tambah', 'user', 'Tambah user laras', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 12:44:29'),
(6, NULL, 'login', 'auth', 'Login berhasil via password: laras', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 12:45:33'),
(7, 1, 'edit', 'role', 'Edit role Admin Desa', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 12:47:46'),
(8, 2, 'tambah', 'keluarga', 'Tambah KK 1111111111111111', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 12:59:22'),
(9, 2, 'edit', 'penduduk', 'Edit penduduk NIK 2222222222222222 (Suharsi)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 12:59:41'),
(10, 2, 'tambah', 'penduduk', 'Tambah penduduk NIK 3173060507040009 (Arko Yodha Utama)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 12:59:56'),
(11, 2, 'export', 'penduduk', 'Cetak PDF 2 data penduduk', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 13:01:34'),
(12, 2, 'edit', 'penduduk', 'Edit penduduk NIK 3173060507040009 (Arko Yodha Utama)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 13:02:19'),
(13, 2, 'tambah', 'Album Galeri', 'Album Galeri #1 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 13:07:33'),
(14, 2, 'tambah', 'Galeri', 'Galeri #1 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 13:08:22'),
(15, 2, 'edit', 'instagram', 'Ubah koneksi Instagram', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 14:07:13'),
(16, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 15:53:53'),
(17, 1, 'edit', 'pengaturan', 'Reset cache & naikkan versi aset pengunjung', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 15:59:22'),
(18, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:11:01'),
(19, 1, 'edit', 'pengaturan', 'Ganti og_image website', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:11:59'),
(20, 1, 'edit', 'pengaturan', 'Update pengaturan grup: umum', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:11:59'),
(21, 1, 'edit', 'pengaturan', 'Ganti logo website', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:12:42'),
(22, 1, 'edit', 'pengaturan', 'Ganti favicon website', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:12:43'),
(23, 1, 'edit', 'pengaturan', 'Ganti hero_image website', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:12:43'),
(24, 1, 'edit', 'pengaturan', 'Update pengaturan grup: tampilan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:12:43'),
(25, 1, 'edit', 'pengaturan', 'Update pengaturan grup: sosial', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:15:10'),
(26, 1, 'edit', 'pengaturan', 'Update pengaturan grup: sosial', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:16:52'),
(27, 1, 'edit', 'pengaturan', 'Update pengaturan grup: fitur', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:17:22'),
(28, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifweb', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:18:12'),
(29, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifweb', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:18:38'),
(30, 1, 'edit', 'berita', 'Edit berita: Selamat Datang di Website Resmi Desa Sambi', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:37:20'),
(31, 1, 'tambah', 'instagram', 'Kirim berita ke Instagram: Selamat Datang di Website Resmi Desa Sambi (published)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-28 17:37:48'),
(32, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-28 22:50:42'),
(33, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:25:41'),
(34, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifikasi', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:27:19'),
(35, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifikasi', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:28:06'),
(36, 1, 'wa', 'notifikasi', 'WA chat ke admin 6285701919766: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:28:22'),
(37, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifikasi', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:30:07'),
(38, 1, 'edit', 'pengaturan', 'Update pengaturan grup: notifikasi', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:30:20'),
(39, 1, 'wa', 'notifikasi', 'WA ke pemohon 6285701919766: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:31:31'),
(40, 1, 'wa', 'notifikasi', 'WA surat ke admin 6282112578358: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:31:31'),
(41, 1, 'wa', 'notifikasi', 'WA ke pemohon 6285701919766: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:33:38'),
(42, 1, 'edit', 'layanan', 'Update status permohonan LYN-261129-496A9 menjadi diproses', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:33:38'),
(43, 1, 'wa', 'notifikasi', 'Kirim link surat LYN-261129-496A9: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:35:05'),
(44, 1, 'edit', 'layanan', 'Update status permohonan LYN-261129-496A9 menjadi selesai + kirim file surat via WA', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:35:05'),
(45, 1, 'wa', 'notifikasi', 'WA aduan ke admin 6282112578358: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:39:31'),
(46, 1, 'edit', 'pengaduan', 'Balas pengaduan #1', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:40:09'),
(47, 1, 'edit', 'akun', 'Update profil/password akun sendiri', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:41:00'),
(48, 1, 'edit', 'akun', 'Update profil/password akun sendiri', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:41:41'),
(49, 1, 'ban', 'livechat', 'Blokir IP 103.172.70.33 (Arko Yodhas)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:42:57'),
(50, 1, 'ban', 'livechat', 'Buka blokir IP 103.172.70.33', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:43:32'),
(51, 1, 'ban', 'kunjungan', 'Blokir IP 103.172.70.33', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:46:04'),
(52, 1, 'ban', 'kunjungan', 'Buka blokir IP 103.172.70.33', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-29 02:49:06'),
(53, NULL, 'wa', 'notifikasi', 'WA chat ke admin 6282112578358: terkirim', '38.128.66.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 11:19:47'),
(54, NULL, 'login', 'auth', 'Login berhasil via password: arko', '38.128.66.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', '2026-11-30 11:24:53'),
(55, NULL, 'wa', 'notifikasi', 'WA chat ke admin 6282112578358: terkirim', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 11:29:12'),
(56, NULL, 'login', 'auth', 'Login berhasil via password: arko', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 11:58:58'),
(57, 1, 'ban', 'livechat', 'Blokir IP 103.172.70.33 (tes)', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 11:59:10'),
(58, 1, 'chat', 'livechat', 'Tutup room chat 0a03311e-3e82-a9d3820f0d9a', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 11:59:21'),
(59, 1, 'tambah', 'Album Galeri', 'Album Galeri #2 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:01:10'),
(60, 1, 'tambah', 'galeri', 'Upload massal 2 foto', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:02:49'),
(61, 1, 'tambah', 'Galeri', 'Galeri #4 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:03:45'),
(62, 1, 'tambah', 'Galeri', 'Galeri #5 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:03:53'),
(63, 1, 'edit', 'Galeri', 'Galeri #5 diperbarui', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:04:27'),
(64, 1, 'tambah', 'Galeri', 'Galeri #6 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:05:14'),
(65, 1, 'tambah', 'Galeri', 'Galeri #7 ditambahkan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:05:51'),
(66, 1, 'ban', 'kunjungan', 'Buka blokir IP 103.172.70.33', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', '2026-11-30 12:14:05');

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_face_login_attempts`
--

CREATE TABLE `admin_face_login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `similarity` decimal(6,5) DEFAULT NULL,
  `threshold` decimal(6,5) DEFAULT NULL,
  `matched_profiles` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reason` varchar(60) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `admin_face_profiles`
--

CREATE TABLE `admin_face_profiles` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `label` varchar(120) NOT NULL DEFAULT 'Dataset wajah',
  `descriptor` longtext NOT NULL,
  `sample_count` smallint(5) UNSIGNED NOT NULL DEFAULT 1,
  `threshold` decimal(4,3) NOT NULL DEFAULT 0.815,
  `model_version` varchar(80) NOT NULL DEFAULT 'human-3.3.6-faceres',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `agendas`
--

CREATE TABLE `agendas` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `pic` varchar(150) DEFAULT NULL,
  `status` enum('akan_datang','berlangsung','selesai','dibatalkan') NOT NULL DEFAULT 'akan_datang',
  `documentation` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `announcements`
--

CREATE TABLE `announcements` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_important` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `announcements`
--

INSERT INTO `announcements` (`id`, `title`, `content`, `attachment`, `is_important`, `is_active`, `start_date`, `end_date`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Website Resmi Desa Sambi Telah Diluncurkan', '<p>Pengumuman contoh. Silakan ubah atau hapus melalui menu Pengumuman di panel admin.</p>', NULL, 0, 1, '2026-11-28', NULL, 1, NULL, '2026-11-28 03:44:30', '2026-11-28 03:44:30', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `background_music`
--

CREATE TABLE `background_music` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `file_type` varchar(10) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT 0,
  `volume` tinyint(3) UNSIGNED NOT NULL DEFAULT 50,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `autoplay` tinyint(1) NOT NULL DEFAULT 0,
  `loop_music` tinyint(1) NOT NULL DEFAULT 1,
  `display_position` varchar(20) NOT NULL DEFAULT 'kanan-bawah',
  `active_pages` varchar(100) NOT NULL DEFAULT 'semua',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bansos_programs`
--

CREATE TABLE `bansos_programs` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL COMMENT 'PKH, BPNT, BLT-DD, dll',
  `deskripsi` text DEFAULT NULL,
  `sumber_dana` varchar(100) DEFAULT NULL,
  `tahun` year(4) NOT NULL,
  `nilai_per_penerima` bigint(20) DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `bansos_recipients`
--

CREATE TABLE `bansos_recipients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `program_id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `nik` varchar(16) DEFAULT NULL COMMENT 'ditampilkan ter-mask ke publik',
  `alamat` varchar(200) DEFAULT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `keterangan` varchar(200) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `blocked_ips`
--

CREATE TABLE `blocked_ips` (
  `id` int(10) UNSIGNED NOT NULL,
  `ip` varchar(45) NOT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `budget_transparencies`
--

CREATE TABLE `budget_transparencies` (
  `id` int(10) UNSIGNED NOT NULL,
  `year` smallint(6) NOT NULL,
  `type` enum('pendapatan','belanja','pembiayaan') NOT NULL DEFAULT 'belanja',
  `category` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `budget_amount` decimal(16,2) NOT NULL DEFAULT 0.00,
  `realization_amount` decimal(16,2) DEFAULT 0.00,
  `source` varchar(80) DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_admin_initiations`
--

CREATE TABLE `chat_admin_initiations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` char(36) NOT NULL,
  `visitor_device_id` bigint(20) UNSIGNED NOT NULL,
  `admin_user_id` int(10) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `page_path` varchar(190) DEFAULT NULL,
  `first_message` varchar(500) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_messages`
--

CREATE TABLE `chat_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `room_id` char(36) NOT NULL,
  `sender` varchar(10) NOT NULL,
  `sender_user_id` int(10) UNSIGNED DEFAULT NULL,
  `body` text NOT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_messages`
--

INSERT INTO `chat_messages` (`id`, `room_id`, `sender`, `sender_user_id`, `body`, `delivered_at`, `read_at`, `created_at`) VALUES
(1, '6d64b76a-5c76-88577895c3d3', 'user', NULL, 'test', '2026-11-29 02:29:06', '2026-11-29 02:42:49', '2026-11-29 02:28:22'),
(2, '0a03311e-3e82-a9d3820f0d9a', 'user', NULL, 'tes', '2026-11-30 11:59:06', '2026-11-30 11:59:11', '2026-11-30 11:19:47'),
(3, '13075881-f6f4-993c92beec64', 'user', NULL, 'tes', '2026-11-30 11:59:06', '2026-11-30 11:59:07', '2026-11-30 11:29:12');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_quick_replies`
--

CREATE TABLE `chat_quick_replies` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(80) NOT NULL,
  `body` varchar(1000) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_quick_replies`
--

INSERT INTO `chat_quick_replies` (`id`, `title`, `body`, `is_active`, `sort_order`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'Tawarkan bantuan', 'Ada yang bisa kami bantu?', 1, 10, NULL, '2026-07-25 23:57:37', '2026-07-25 23:57:37'),
(2, 'Lengkapi data', 'Silakan lengkapi data berikut agar kami dapat membantu prosesnya.', 1, 20, NULL, '2026-07-25 23:57:37', '2026-07-25 23:57:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `chat_rooms`
--

CREATE TABLE `chat_rooms` (
  `id` char(36) NOT NULL,
  `visitor_name` varchar(60) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `device` varchar(20) DEFAULT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(30) DEFAULT NULL,
  `country` varchar(80) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `visitor_device_id` bigint(20) UNSIGNED DEFAULT NULL,
  `initiated_by_admin_id` int(10) UNSIGNED DEFAULT NULL,
  `initiated_at` datetime DEFAULT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'open',
  `unread_admin` int(11) NOT NULL DEFAULT 0,
  `unread_user` int(11) NOT NULL DEFAULT 0,
  `typing_user` datetime DEFAULT NULL,
  `typing_admin` datetime DEFAULT NULL,
  `last_message` varchar(160) DEFAULT NULL,
  `last_message_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `chat_rooms`
--

INSERT INTO `chat_rooms` (`id`, `visitor_name`, `ip_address`, `user_agent`, `device`, `browser`, `os`, `country`, `city`, `visitor_device_id`, `initiated_by_admin_id`, `initiated_at`, `status`, `unread_admin`, `unread_user`, `typing_user`, `typing_admin`, `last_message`, `last_message_at`, `created_at`) VALUES
('0a03311e-3e82-a9d3820f0d9a', 'test', '38.128.66.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'desktop', 'Chrome', 'Windows', NULL, NULL, 4, NULL, NULL, 'closed', 0, 0, '2026-11-30 11:19:47', NULL, 'tes', '2026-11-30 11:19:47', '2026-11-30 11:19:40'),
('13075881-f6f4-993c92beec64', 'tes', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', 'Indonesia', 'Surakarta', 195, NULL, NULL, 'closed', 0, 0, '2026-11-30 11:29:11', NULL, 'tes', '2026-11-30 11:29:12', '2026-11-30 11:29:08'),
('6d64b76a-5c76-88577895c3d3', 'Arko Yodhas', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'desktop', 'Chrome', 'Windows', NULL, NULL, 4, NULL, NULL, 'closed', 0, 0, '2026-11-29 02:28:22', NULL, 'test', '2026-11-29 02:28:22', '2026-11-29 02:28:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `complaints`
--

CREATE TABLE `complaints` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket` varchar(30) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `kontak` varchar(150) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `content` text NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('diterima','diproses','selesai','ditolak') NOT NULL DEFAULT 'diterima',
  `priority` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `complaints`
--

INSERT INTO `complaints` (`id`, `ticket`, `nama`, `kontak`, `category`, `content`, `attachment`, `is_anonymous`, `status`, `priority`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'ADU-261129-995B5', 'Arko Yodhas', '6285701919766', 'Infrastruktur', 'ada jalanrusak didaerah desa sambi', NULL, 0, 'selesai', 0, '2026-11-29 02:39:31', '2026-11-29 02:42:46', '2026-11-29 02:42:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `complaint_responses`
--

CREATE TABLE `complaint_responses` (
  `id` int(10) UNSIGNED NOT NULL,
  `complaint_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `response` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `complaint_responses`
--

INSERT INTO `complaint_responses` (`id`, `complaint_id`, `user_id`, `response`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'baik', '2026-11-29 02:40:09', '2026-11-29 02:40:09');

-- --------------------------------------------------------

--
-- Struktur dari tabel `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `development_projects`
--

CREATE TABLE `development_projects` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `description` text DEFAULT NULL,
  `year` smallint(6) NOT NULL,
  `source` varchar(80) DEFAULT NULL,
  `budget` decimal(16,2) DEFAULT 0.00,
  `realization` decimal(16,2) DEFAULT 0.00,
  `progress` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` varchar(30) NOT NULL DEFAULT 'perencanaan',
  `location` varchar(200) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `document` varchar(255) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `documents`
--

CREATE TABLE `documents` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `category` varchar(80) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `file_type` varchar(10) DEFAULT NULL,
  `file_size` int(10) UNSIGNED DEFAULT 0,
  `year` smallint(6) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_public` tinyint(1) NOT NULL DEFAULT 1,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `downloads` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `emergency_contacts`
--

CREATE TABLE `emergency_contacts` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(30) NOT NULL DEFAULT 'lainnya',
  `phone` varchar(20) NOT NULL,
  `has_whatsapp` tinyint(1) NOT NULL DEFAULT 0,
  `icon` varchar(40) NOT NULL DEFAULT 'bi-telephone-fill',
  `color` varchar(7) NOT NULL DEFAULT '#DC2626',
  `sort_order` int(11) NOT NULL DEFAULT 99,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `emergency_contacts`
--

INSERT INTO `emergency_contacts` (`id`, `name`, `category`, `phone`, `has_whatsapp`, `icon`, `color`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Panggilan Darurat 112', 'darurat', '112', 0, 'bi-telephone-fill', '#DC2626', 1, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL),
(2, 'Ambulans / Gawat Darurat', 'ambulans', '119', 0, 'bi-heart-pulse-fill', '#E11D48', 2, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL),
(3, 'Polisi', 'polisi', '110', 0, 'bi-shield-fill-check', '#1D4ED8', 3, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL),
(4, 'Pemadam Kebakaran', 'damkar', '113', 0, 'bi-fire', '#EA580C', 4, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL),
(5, 'Basarnas (SAR)', 'bpbd', '115', 0, 'bi-life-preserver', '#0891B2', 5, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL),
(6, 'Mobil Siaga Desa', 'mobil_siaga', '082112578258', 1, 'bi-truck-front-fill', '#00B589', 6, 1, '2026-11-28 04:40:02', '2026-11-28 04:40:02', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_activity_rewards`
--

CREATE TABLE `entertainment_activity_rewards` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `reward_date` date NOT NULL,
  `activity_key` varchar(40) NOT NULL,
  `source_key` varchar(190) DEFAULT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_daily_bonuses`
--

CREATE TABLE `entertainment_daily_bonuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `bonus_date` date NOT NULL,
  `bonus_key` varchar(40) NOT NULL,
  `points` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_daily_boxes`
--

CREATE TABLE `entertainment_daily_boxes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `claim_date` date NOT NULL,
  `reward_label` varchar(100) NOT NULL,
  `reward_points` int(11) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_daily_games`
--

CREATE TABLE `entertainment_daily_games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `play_date` date NOT NULL,
  `game_type` varchar(30) NOT NULL,
  `attempts` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `best_score` int(11) NOT NULL DEFAULT 0,
  `points_awarded` int(11) NOT NULL DEFAULT 0,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_devices`
--

CREATE TABLE `entertainment_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `token_hint` char(12) NOT NULL,
  `nickname` varchar(32) DEFAULT NULL,
  `avatar_key` varchar(30) NOT NULL DEFAULT 'leaf',
  `frame_key` varchar(30) NOT NULL DEFAULT 'simple',
  `featured_badge` varchar(40) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `device` varchar(20) DEFAULT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(30) DEFAULT NULL,
  `total_points` int(11) NOT NULL DEFAULT 0,
  `current_streak` int(11) NOT NULL DEFAULT 0,
  `longest_streak` int(11) NOT NULL DEFAULT 0,
  `last_visit_date` date DEFAULT NULL,
  `last_play_date` date DEFAULT NULL,
  `first_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_device_badges`
--

CREATE TABLE `entertainment_device_badges` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `badge_key` varchar(40) NOT NULL,
  `awarded_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_device_ips`
--

CREATE TABLE `entertainment_device_ips` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `first_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `visit_count` int(10) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_events`
--

CREATE TABLE `entertainment_events` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `event_type` varchar(40) NOT NULL,
  `game_type` varchar(30) DEFAULT NULL,
  `score` int(11) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) NOT NULL,
  `page_path` varchar(190) DEFAULT NULL,
  `meta_json` longtext DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_facts`
--

CREATE TABLE `entertainment_facts` (
  `id` int(10) UNSIGNED NOT NULL,
  `category` varchar(60) NOT NULL,
  `content` varchar(700) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `entertainment_facts`
--

INSERT INTO `entertainment_facts` (`id`, `category`, `content`, `is_active`, `sort_order`, `created_at`) VALUES
(1, 'Kesehatan', 'Minum air secara teratur membantu tubuh menjaga suhu, konsentrasi, dan fungsi organ.', 1, 10, '2026-11-28 19:35:11'),
(2, 'Keamanan Digital', 'Gunakan kata sandi yang berbeda untuk setiap akun dan aktifkan verifikasi dua langkah bila tersedia.', 1, 20, '2026-11-28 19:35:11'),
(3, 'Teknologi', 'QR Code dapat menyimpan teks, tautan, kontak, atau informasi verifikasi dalam pola dua dimensi.', 1, 30, '2026-11-28 19:35:11'),
(4, 'Lingkungan', 'Memisahkan sampah organik dan anorganik membuat proses pengolahan dan daur ulang lebih efektif.', 1, 40, '2026-11-28 19:35:11'),
(5, 'Pengetahuan', 'Lebah berkomunikasi tentang arah sumber makanan melalui gerakan yang dikenal sebagai tarian waggle.', 1, 50, '2026-11-28 19:35:11'),
(6, 'Kesehatan', 'Berjalan kaki ringan secara rutin dapat membantu menjaga kebugaran jantung dan kualitas tidur.', 1, 60, '2026-11-28 19:35:11'),
(7, 'Keamanan Digital', 'Jangan pernah membagikan kode OTP, PIN, atau kata sandi kepada siapa pun.', 1, 70, '2026-11-28 19:35:11'),
(8, 'Budaya', 'Gotong royong merupakan nilai sosial yang menekankan kerja bersama untuk kepentingan bersama.', 1, 80, '2026-11-28 19:35:11'),
(9, 'Teknologi', 'Cache browser membantu halaman yang pernah dikunjungi dimuat lebih cepat.', 1, 90, '2026-11-28 19:35:11'),
(10, 'Lingkungan', 'Menanam tanaman lokal dapat membantu menyediakan habitat bagi serangga penyerbuk.', 1, 100, '2026-11-28 19:35:11'),
(11, 'Pengetahuan', 'Satu hari di Bumi berlangsung sekitar 23 jam 56 menit bila dihitung terhadap bintang-bintang.', 1, 110, '2026-11-28 19:35:11'),
(12, 'Kesehatan', 'Istirahat singkat setelah menatap layar dapat membantu mengurangi ketegangan mata.', 1, 120, '2026-11-28 19:35:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_game_sessions`
--

CREATE TABLE `entertainment_game_sessions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `game_type` varchar(30) NOT NULL,
  `nonce_hash` char(64) NOT NULL DEFAULT '',
  `min_seconds` smallint(5) UNSIGNED NOT NULL DEFAULT 5,
  `started_at` datetime NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `client_seconds` int(10) UNSIGNED DEFAULT NULL,
  `client_moves` int(10) UNSIGNED DEFAULT NULL,
  `config_value` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `created_ip` varchar(45) NOT NULL DEFAULT '',
  `ip_address` varchar(45) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_polls`
--

CREATE TABLE `entertainment_polls` (
  `id` int(10) UNSIGNED NOT NULL,
  `question` varchar(500) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `starts_at` datetime DEFAULT NULL,
  `ends_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `entertainment_polls`
--

INSERT INTO `entertainment_polls` (`id`, `question`, `is_active`, `starts_at`, `ends_at`, `created_at`, `updated_at`) VALUES
(1, 'Konten apa yang paling ingin Anda lihat lebih sering di website?', 1, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_poll_options`
--

CREATE TABLE `entertainment_poll_options` (
  `id` int(10) UNSIGNED NOT NULL,
  `poll_id` int(10) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `entertainment_poll_options`
--

INSERT INTO `entertainment_poll_options` (`id`, `poll_id`, `label`, `sort_order`) VALUES
(1, 1, 'Informasi layanan', 10),
(2, 1, 'Berita dan kegiatan', 20),
(3, 1, 'Tips bermanfaat', 30),
(4, 1, 'Konten hiburan', 40);

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_poll_votes`
--

CREATE TABLE `entertainment_poll_votes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `poll_id` int(10) UNSIGNED NOT NULL,
  `option_id` int(10) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_quiz_answers`
--

CREATE TABLE `entertainment_quiz_answers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `answer_option` char(1) NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  `points` int(11) NOT NULL DEFAULT 0,
  `answer_date` date NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_quiz_assignments`
--

CREATE TABLE `entertainment_quiz_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `assignment_date` date NOT NULL,
  `question_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_quiz_questions`
--

CREATE TABLE `entertainment_quiz_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `question` varchar(500) NOT NULL,
  `option_a` varchar(255) NOT NULL,
  `option_b` varchar(255) NOT NULL,
  `option_c` varchar(255) NOT NULL,
  `option_d` varchar(255) NOT NULL,
  `correct_option` char(1) NOT NULL,
  `explanation` varchar(500) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `source` varchar(20) NOT NULL DEFAULT 'manual',
  `ai_batch_date` date DEFAULT NULL,
  `category` varchar(60) DEFAULT NULL,
  `difficulty` varchar(20) DEFAULT NULL,
  `question_hash` char(64) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `entertainment_quiz_questions`
--

INSERT INTO `entertainment_quiz_questions` (`id`, `question`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `explanation`, `is_active`, `sort_order`, `source`, `ai_batch_date`, `category`, `difficulty`, `question_hash`, `created_at`, `updated_at`) VALUES
(1, 'Bhinneka Tunggal Ika memiliki arti…', 'Berbeda-beda tetapi tetap satu', 'Bersatu kita teguh', 'Maju bersama bangsa', 'Gotong royong selamanya', 'A', 'Semboyan Bhinneka Tunggal Ika berarti berbeda-beda tetapi tetap satu.', 1, 10, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(2, 'Planet terbesar dalam tata surya adalah…', 'Bumi', 'Mars', 'Jupiter', 'Saturnus', 'C', 'Jupiter merupakan planet terbesar dalam tata surya.', 1, 20, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(3, 'Air membeku pada suhu berapa derajat Celsius?', '0°C', '10°C', '32°C', '100°C', 'A', 'Pada tekanan normal, air membeku pada 0°C.', 1, 30, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(4, 'Hewan yang mengalami metamorfosis sempurna adalah…', 'Ayam', 'Kupu-kupu', 'Kucing', 'Ikan', 'B', 'Kupu-kupu melalui tahap telur, larva, pupa, dan dewasa.', 1, 40, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(5, 'Pulau terluas di Indonesia adalah…', 'Jawa', 'Bali', 'Madura', 'Kalimantan', 'D', 'Bagian Indonesia di Pulau Kalimantan merupakan wilayah pulau terluas di Indonesia.', 1, 50, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(6, 'Perangkat untuk mengukur suhu disebut…', 'Barometer', 'Termometer', 'Higrometer', 'Speedometer', 'B', 'Termometer digunakan untuk mengukur suhu.', 1, 60, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(7, 'Sumber energi utama bagi bumi adalah…', 'Bulan', 'Angin', 'Matahari', 'Air', 'C', 'Sebagian besar energi di bumi berasal dari Matahari.', 1, 70, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(8, 'Lawan kata “optimis” adalah…', 'Pesimis', 'Aktif', 'Kreatif', 'Objektif', 'A', 'Optimis berlawanan makna dengan pesimis.', 1, 80, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(9, 'Hasil dari 12 × 8 adalah…', '84', '88', '92', '96', 'D', '12 dikalikan 8 sama dengan 96.', 1, 90, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(10, 'Organ tubuh yang memompa darah adalah…', 'Paru-paru', 'Ginjal', 'Jantung', 'Hati', 'C', 'Jantung memompa darah ke seluruh tubuh.', 1, 100, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(11, 'Bahasa pemrograman yang berjalan langsung di browser adalah…', 'JavaScript', 'SQL', 'PHP', 'C', 'A', 'JavaScript merupakan bahasa utama yang dijalankan langsung oleh browser.', 1, 110, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11'),
(12, 'Satu jam terdiri dari berapa menit?', '30', '45', '60', '90', 'C', 'Satu jam terdiri dari 60 menit.', 1, 120, 'manual', NULL, NULL, NULL, NULL, '2026-11-28 19:35:11', '2026-11-28 19:35:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_story_progress`
--

CREATE TABLE `entertainment_story_progress` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `story_key` varchar(40) NOT NULL,
  `node_key` varchar(40) NOT NULL,
  `path_json` longtext DEFAULT NULL,
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `entertainment_wheel_spins`
--

CREATE TABLE `entertainment_wheel_spins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `device_id` bigint(20) UNSIGNED NOT NULL,
  `spin_date` date NOT NULL,
  `prize_label` varchar(80) NOT NULL,
  `prize_points` int(11) NOT NULL DEFAULT 0,
  `ip_address` varchar(45) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_effects`
--

CREATE TABLE `event_effects` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_name` varchar(150) NOT NULL,
  `event_type` varchar(40) NOT NULL DEFAULT 'custom',
  `effect_type` varchar(30) NOT NULL DEFAULT 'confetti',
  `message` varchar(255) DEFAULT NULL,
  `banner_text` varchar(255) DEFAULT NULL,
  `color_scheme` varchar(200) DEFAULT '#e63946,#ffffff',
  `theme_color` varchar(10) DEFAULT NULL,
  `intensity` varchar(15) NOT NULL DEFAULT 'sedang',
  `duration` int(11) NOT NULL DEFAULT 12,
  `frequency` int(11) NOT NULL DEFAULT 0,
  `active_pages` varchar(100) NOT NULL DEFAULT 'semua',
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL DEFAULT '00:00:00',
  `end_time` time NOT NULL DEFAULT '23:59:59',
  `closable_by_user` tinyint(1) NOT NULL DEFAULT 1,
  `show_once_per_visit` tinyint(1) NOT NULL DEFAULT 0,
  `priority` int(11) NOT NULL DEFAULT 1,
  `music_id` int(10) UNSIGNED DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `event_effects`
--

INSERT INTO `event_effects` (`id`, `event_name`, `event_type`, `effect_type`, `message`, `banner_text`, `color_scheme`, `theme_color`, `intensity`, `duration`, `frequency`, `active_pages`, `is_active`, `start_date`, `end_date`, `start_time`, `end_time`, `closable_by_user`, `show_once_per_visit`, `priority`, `music_id`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'HUT Republik Indonesia', 'hut-ri', 'confetti', 'Dirgahayu Republik Indonesia! Merdeka!', '🇮🇩 Dirgahayu Republik Indonesia - Merdeka!', '#e63946,#ffffff', '#b02a37', 'ramai', 15, 0, 'semua', 1, '2026-08-17', '2026-08-17', '00:00:00', '23:59:59', 1, 0, 1, 1, NULL, 1, '2026-07-08 22:07:33', '2026-07-09 02:40:31', NULL),
(2, 'Hari Pahlawan', 'hari-pahlawan', 'sparkle', 'Selamat Hari Pahlawan. Jasa para pahlawan selalu di hati kita.', 'Peringatan Hari Pahlawan 10 November', '#e63946,#ffffff', '#8b1e28', 'sedang', 12, 0, 'beranda', 1, '2026-11-10', '2026-11-10', '07:00:00', '23:59:00', 1, 1, 2, NULL, NULL, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(3, 'Tahun Baru', 'tahun-baru', 'fireworks', 'Selamat Tahun Baru! Semoga desa kita semakin maju.', '🎆 Selamat Tahun Baru dari Pemerintah Desa', '#ffd166,#ef476f,#06d6a0,#118ab2', NULL, 'ramai', 20, 5, 'semua', 1, '2026-12-31', '2027-01-01', '20:00:00', '01:00:00', 1, 0, 3, NULL, NULL, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(5, 'Selamat Datang Di Website Resmi Desa Sambi', 'custom', 'confetti', 'Rilis Website Resmi Desa Sambi V2 🎉', 'Website Resmi Desa Sambi', '#3d9bff,#ffffff', '#2d90fb', 'ramai', 5, 0, 'semua', 0, '2026-07-09', '2030-07-09', '00:00:00', '23:59:00', 0, 1, 1, 1, 1, 1, '2026-07-09 03:24:23', '2026-07-21 02:59:01', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_effect_logs`
--

CREATE TABLE `event_effect_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_effect_id` int(10) UNSIGNED NOT NULL,
  `action` varchar(40) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `event_effect_schedules`
--

CREATE TABLE `event_effect_schedules` (
  `id` int(10) UNSIGNED NOT NULL,
  `event_effect_id` int(10) UNSIGNED NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL DEFAULT '00:00:00',
  `end_time` time NOT NULL DEFAULT '23:59:59',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `families`
--

CREATE TABLE `families` (
  `id` int(10) UNSIGNED NOT NULL,
  `no_kk` char(16) NOT NULL,
  `kepala_keluarga` varchar(150) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `dusun_id` int(10) UNSIGNED DEFAULT NULL,
  `rw_id` int(10) UNSIGNED DEFAULT NULL,
  `rt_id` int(10) UNSIGNED DEFAULT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'aktif',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `families`
--

INSERT INTO `families` (`id`, `no_kk`, `kepala_keluarga`, `alamat`, `dusun_id`, `rw_id`, `rt_id`, `status`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1111111111111111', 'Suharsi', 'basan sambirejo sragen', NULL, NULL, NULL, 'aktif', 2, '2026-11-28 12:59:22', '2026-11-28 13:02:19', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `family_members`
--

CREATE TABLE `family_members` (
  `id` int(10) UNSIGNED NOT NULL,
  `family_id` int(10) UNSIGNED NOT NULL,
  `resident_id` int(10) UNSIGNED NOT NULL,
  `hubungan` varchar(40) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `family_members`
--

INSERT INTO `family_members` (`id`, `family_id`, `resident_id`, `hubungan`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 'Kepala Keluarga', '2026-11-28 12:59:41', '2026-11-28 12:59:41'),
(5, 1, 2, 'Anak', '2026-11-28 13:02:19', '2026-11-28 13:02:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `faqs`
--

CREATE TABLE `faqs` (
  `id` int(10) UNSIGNED NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 99,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `sort_order`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Bagaimana cara mengajukan surat secara online?', 'Buka menu Layanan, pilih jenis surat yang dibutuhkan, isi formulir beserta data pendukung, lalu kirim. Anda akan menerima nomor tiket untuk memantau status pengajuan.', 1, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL),
(2, 'Berapa lama surat selesai diproses?', 'Sebagian besar surat selesai dalam 1 hari kerja setelah data dinyatakan lengkap. Surat tertentu seperti keterangan ahli waris dapat memerlukan waktu lebih lama.', 2, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL),
(3, 'Apakah pengurusan surat dikenakan biaya?', 'Tidak. Seluruh layanan administrasi surat di Kantor Desa tidak dipungut biaya (gratis).', 3, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL),
(4, 'Bagaimana cara mengecek status pengajuan surat?', 'Buka halaman Cek Status Layanan, lalu masukkan nomor tiket yang Anda terima saat mengirim pengajuan.', 4, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL),
(5, 'Bagaimana cara menyampaikan pengaduan atau aspirasi?', 'Gunakan menu Pengaduan untuk mengirim aduan beserta foto pendukung. Pengaduan dapat dilacak dengan nomor tiket dan akan ditindaklanjuti oleh perangkat desa.', 5, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL),
(6, 'Kapan jam pelayanan Kantor Desa?', 'Pelayanan tatap muka dibuka pada hari kerja, Senin sampai Jumat. Jadwal lengkap tercantum di bagian kontak pada bawah halaman.', 6, 1, '2026-11-28 04:00:34', '2026-11-28 04:00:34', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `feedback_questions`
--

CREATE TABLE `feedback_questions` (
  `id` int(10) UNSIGNED NOT NULL,
  `label` varchar(255) NOT NULL,
  `type` enum('rating','choice','text','textarea') NOT NULL DEFAULT 'rating',
  `options` text DEFAULT NULL COMMENT 'JSON array untuk type=choice',
  `required` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `feedback_questions`
--

INSERT INTO `feedback_questions` (`id`, `label`, `type`, `options`, `required`, `sort_order`, `is_active`) VALUES
(2, 'Seberapa membantu Website Desa untuk mendapatkan informasi?', 'rating', NULL, 0, 3, 0),
(3, 'Saran atau masukan untuk kami', 'textarea', NULL, 0, 5, 0),
(4, 'Bagaimana pengalaman Anda mengunjungi website desa kami?', 'rating', NULL, 0, 2, 0),
(5, 'Informasi apa yang paling Anda cari?', 'choice', '[\"Berita\",\"Agenda\",\"Layanan\",\"Dana Desa\",\"IDM\",\"Bansos\",\"Stunting\",\"Lainnya\"]', 0, 4, 0),
(6, 'Saran atau masukan untuk kami', 'textarea', NULL, 0, 6, 0),
(7, 'Apakah Anda menemukan info yang anda mau cari?', 'choice', '[\"Ya, seluruhnya\",\"Sebagian saja\",\"Tidak\"]', 1, 7, 1),
(8, 'Informasi apa yang tidak ditemukan?', 'text', NULL, 0, 8, 1),
(9, 'Berapa lama sampai menemukan info yang anda mau cari?', 'choice', '[\"<1 menit\",\"1–3 menit\",\">3 menit\",\"Tidak ketemu\"]', 0, 9, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `feedback_responses`
--

CREATE TABLE `feedback_responses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `respondent_name` varchar(120) DEFAULT NULL,
  `answers` longtext NOT NULL COMMENT 'JSON {question_id: answer}',
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `galleries`
--

CREATE TABLE `galleries` (
  `id` int(10) UNSIGNED NOT NULL,
  `album_id` int(10) UNSIGNED DEFAULT NULL,
  `type` enum('foto','video') NOT NULL DEFAULT 'foto',
  `title` varchar(200) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `youtube_url` varchar(255) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `year` smallint(6) DEFAULT NULL,
  `protected` tinyint(1) NOT NULL DEFAULT 0,
  `watermark` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `is_banner` tinyint(1) NOT NULL DEFAULT 0,
  `banner_title` varchar(150) DEFAULT NULL,
  `banner_desc` varchar(400) DEFAULT NULL,
  `banner_order` int(11) NOT NULL DEFAULT 99
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `galleries`
--

INSERT INTO `galleries` (`id`, `album_id`, `type`, `title`, `file_path`, `youtube_url`, `category`, `year`, `protected`, `watermark`, `is_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`, `is_banner`, `banner_title`, `banner_desc`, `banner_order`) VALUES
(1, 1, 'foto', 'APBDes', 'gallery/20261128-6f5c2404b1e43d3d.jpg', NULL, 'Data', 2025, 1, 0, 1, NULL, '2026-11-28 13:08:22', '2026-11-28 13:08:22', NULL, 1, NULL, NULL, 99),
(2, 2, 'foto', 'Pertemuan Kelas Ibu hamil', 'gallery/20261130-3d81dbf77e2758e4.jpg', NULL, NULL, 2026, 1, 0, 1, NULL, '2026-11-30 12:02:49', '2026-11-30 12:02:49', NULL, 0, NULL, NULL, 99),
(3, 2, 'foto', 'Pertemuan Kelas Ibu hamil', 'gallery/20261130-7532df19b89aabff.jpg', NULL, NULL, 2026, 1, 0, 1, NULL, '2026-11-30 12:02:49', '2026-11-30 12:02:49', NULL, 0, NULL, NULL, 99),
(4, 2, 'foto', 'Pertemuan Kelas balita', 'gallery/20261130-780b04b9800560d5.jpg', NULL, NULL, 2026, 1, 1, 1, NULL, '2026-11-30 12:03:45', '2026-11-30 12:03:45', NULL, 0, NULL, NULL, 99),
(5, 2, 'foto', 'Pertemuan Kelas balita', 'gallery/20261130-d4d3c503a7a32806.jpg', NULL, NULL, 2026, 1, 0, 1, NULL, '2026-11-30 12:03:53', '2026-11-30 12:04:27', NULL, 0, NULL, NULL, 99),
(6, NULL, 'foto', 'Pemberian PMT Balita Stunting', 'gallery/20261130-118c52cd033c0f37.jpg', NULL, NULL, NULL, 1, 0, 1, NULL, '2026-11-30 12:05:14', '2026-11-30 12:05:14', NULL, 0, NULL, NULL, 99),
(7, 2, 'foto', 'Posyandu', 'gallery/20261130-8b1547c8da13b8e5.jpg', NULL, NULL, NULL, 1, 1, 1, NULL, '2026-11-30 12:05:51', '2026-11-30 12:05:51', NULL, 0, NULL, NULL, 99);

-- --------------------------------------------------------

--
-- Struktur dari tabel `gallery_albums`
--

CREATE TABLE `gallery_albums` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(170) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `year` smallint(6) DEFAULT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `gallery_albums`
--

INSERT INTO `gallery_albums` (`id`, `name`, `slug`, `description`, `category`, `year`, `cover`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'APBDes', 'apbdes', 'APBDes', 'Data', 2015, 'gallery/20261128-58418c1b8014de94.jpg', 1, '2026-11-28 13:07:33', '2026-11-28 13:07:33'),
(2, 'Kesehatan', 'kesehatan', 'Kegiatan Kesehatan Warga Desa Sambi', NULL, NULL, 'gallery/20261130-911314d2a4cfb02c.jpg', 1, '2026-11-30 12:01:10', '2026-11-30 12:01:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `idm_data`
--

CREATE TABLE `idm_data` (
  `id` int(10) UNSIGNED NOT NULL,
  `tahun` year(4) NOT NULL,
  `iks` decimal(5,4) NOT NULL DEFAULT 0.0000 COMMENT 'Indeks Ketahanan Sosial 0-1',
  `ike` decimal(5,4) NOT NULL DEFAULT 0.0000 COMMENT 'Indeks Ketahanan Ekonomi 0-1',
  `ikl` decimal(5,4) NOT NULL DEFAULT 0.0000 COMMENT 'Indeks Ketahanan Lingkungan 0-1',
  `idm` decimal(5,4) GENERATED ALWAYS AS ((`iks` + `ike` + `ikl`) / 3) VIRTUAL,
  `catatan` text DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `import_logs`
--

CREATE TABLE `import_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `filename` varchar(255) DEFAULT NULL,
  `total_rows` int(11) NOT NULL DEFAULT 0,
  `valid_rows` int(11) NOT NULL DEFAULT 0,
  `invalid_rows` int(11) NOT NULL DEFAULT 0,
  `mode` varchar(20) DEFAULT 'skip',
  `note` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `instagram_posts`
--

CREATE TABLE `instagram_posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `news_id` int(10) UNSIGNED DEFAULT NULL,
  `media_type` varchar(10) NOT NULL DEFAULT 'IMAGE',
  `media_path` varchar(255) DEFAULT NULL,
  `caption` text DEFAULT NULL,
  `container_id` varchar(40) DEFAULT NULL,
  `media_id` varchar(40) DEFAULT NULL,
  `permalink` varchar(255) DEFAULT NULL,
  `status` varchar(12) NOT NULL DEFAULT 'pending',
  `error` varchar(500) DEFAULT NULL,
  `source` varchar(10) NOT NULL DEFAULT 'manual',
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `instagram_posts`
--

INSERT INTO `instagram_posts` (`id`, `news_id`, `media_type`, `media_path`, `caption`, `container_id`, `media_id`, `permalink`, `status`, `error`, `source`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 1, 'IMAGE', 'instagram/1980a0a22ee535352e53.jpg', 'Selamat Datang di Website Resmi Desa Sambi\n\nWebsite resmi Desa Sambi kini hadir sebagai pusat informasi dan layanan desa.\n\nBaca selengkapnya di website: https://sambi.my.id/berita/selamat-datang-di-website-resmi-desa-sambi\n\n#DesaSambi', '18619497838064590', '17923777863466112', 'https://www.instagram.com/p/DgSDqmVkzAh/', 'published', NULL, 'manual', 1, '2026-11-28 17:37:35', '2026-11-28 17:37:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `ip_locations`
--

CREATE TABLE `ip_locations` (
  `ip` varchar(45) NOT NULL,
  `country` varchar(80) DEFAULT NULL,
  `country_code` char(2) DEFAULT NULL,
  `region_name` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `isp` varchar(190) DEFAULT NULL,
  `lat` decimal(10,6) DEFAULT NULL,
  `lon` decimal(10,6) DEFAULT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'success',
  `looked_up_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `ip_locations`
--

INSERT INTO `ip_locations` (`ip`, `country`, `country_code`, `region_name`, `city`, `isp`, `lat`, `lon`, `status`, `looked_up_at`) VALUES
('103.172.70.33', 'Indonesia', 'ID', 'Central Java', 'Surakarta', 'AZNET', -7.556110, 110.832000, 'success', '2026-11-29 02:43:47'),
('103.52.212.50', 'Indonesia', 'ID', 'West Java', 'Cirebon', 'PT Awan Data Teknologi', -6.725100, 108.428300, 'success', '2026-11-29 02:48:50'),
('104.253.228.98', 'United States', 'US', 'New York', 'New York City', 'Digital LLC', 40.712700, -74.005900, 'success', '2026-11-29 02:43:50'),
('115.178.237.238', 'Indonesia', 'ID', 'Yogyakarta', 'Gunung Kidul Regency', 'PT WIRELESS INDONESIA ( WIN )', -7.994400, 110.612500, 'success', '2026-11-29 02:46:28'),
('124.156.226.179', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Tencent Cloud Computing (Beijing) Co', 35.689300, 139.689900, 'success', '2026-11-29 02:47:26'),
('13.221.3.84', 'United States', 'US', 'Virginia', 'Ashburn', 'Amazon.com, Inc.', 39.043720, -77.487490, 'success', '2026-11-29 02:45:53'),
('134.209.93.20', 'The Netherlands', 'NL', 'North Holland', 'Amsterdam', 'DigitalOcean, LLC', 52.352000, 4.939200, 'success', '2026-11-29 02:46:53'),
('142.147.225.221', 'United States', 'US', 'Texas', 'Dallas', 'Web2Objects LLC', 32.779700, -96.802200, 'success', '2026-11-29 02:45:54'),
('142.147.225.39', 'United States', 'US', 'Texas', 'Dallas', 'Web2Objects LLC', 32.779700, -96.802200, 'success', '2026-11-29 02:43:50'),
('150.109.119.38', 'Hong Kong', 'HK', 'Kowloon', 'Hong Kong', 'Aceville Pte.ltd', 22.319300, 114.169000, 'success', '2026-11-29 02:49:07'),
('155.133.7.191', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:47:40'),
('159.253.216.218', 'United States', 'US', 'District of Columbia', 'Washington', 'SE-KORTEA', 38.907200, -77.036900, 'success', '2026-11-30 12:14:09'),
('159.65.144.112', 'India', 'IN', 'Karnataka', 'Bengaluru', 'DigitalOcean, LLC', 12.975300, 77.591000, 'success', '2026-11-29 02:48:49'),
('162.62.132.25', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Tencent Cloud Computing (Beijing) Co', 50.116900, 8.683700, 'success', '2026-11-29 02:43:50'),
('162.62.231.139', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Tencent Cloud Computing (Beijing) Co', 50.116900, 8.683700, 'success', '2026-11-29 02:46:07'),
('170.106.107.87', 'United States', 'US', 'California', 'Santa Clara', 'Tencent Cloud Computing (Beijing) Co', 37.353000, -121.954400, 'success', '2026-11-29 02:46:06'),
('170.106.11.141', 'United States', 'US', 'Virginia', 'Ashburn', 'Tencent Cloud Computing (Beijing) Co', 39.046900, -77.490300, 'success', '2026-11-29 02:47:23'),
('170.106.179.68', 'United States', 'US', 'California', 'Santa Clara', 'Tencent Cloud Computing (Beijing) Co', 37.353000, -121.954400, 'success', '2026-11-29 02:46:52'),
('170.106.187.106', 'United States', 'US', 'California', 'Santa Clara', 'Tencent Cloud Computing (Beijing) Co', 37.353000, -121.954400, 'success', '2026-11-30 12:13:52'),
('170.106.35.137', 'United States', 'US', 'Virginia', 'Ashburn', 'Tencent Cloud Computing (Beijing) Co', 39.046900, -77.490300, 'success', '2026-11-30 12:14:08'),
('18.209.240.186', 'United States', 'US', 'Virginia', 'Ashburn', 'Amazon.com, Inc.', 39.043720, -77.487490, 'success', '2026-11-29 02:48:49'),
('183.88.4.246', 'Thailand', 'TH', 'Bangkok', 'Bangkok', 'Triple T Broadband Public Company Limited', 13.710100, 100.454300, 'success', '2026-11-30 12:13:50'),
('185.210.204.38', 'France', 'FR', 'Île-de-France', 'Paris', 'UAB code200', 48.855800, 2.349400, 'success', '2026-11-29 02:46:07'),
('188.190.120.169', 'United Kingdom', 'GB', 'England', 'City of London', 'HostRoyale Technologies Pvt Ltd', 51.513400, -0.089068, 'success', '2026-11-29 02:47:42'),
('212.70.19.95', 'Australia', 'AU', 'Victoria', 'Melbourne', 'HostRoyale Technologies Pvt Ltd', -37.815900, 144.966900, 'success', '2026-11-29 02:47:41'),
('213.255.242.191', 'Germany', 'DE', 'State of Berlin', 'Berlin', 'HostRoyale Technologies Pvt Ltd', 52.520000, 13.405000, 'success', '2026-11-29 02:47:41'),
('216.38.230.115', 'United States', 'US', 'Illinois', 'Chicago', 'Sundance International LLC', 41.878100, -87.629800, 'success', '2026-11-29 02:45:53'),
('32.189.233.141', 'United States', 'US', 'Oregon', 'Boardman', 'Amazon.com, Inc.', 45.839860, -119.700580, 'success', '2026-11-29 02:46:08'),
('34.219.227.65', 'United States', 'US', 'Oregon', 'Boardman', 'Amazon.com, Inc.', 45.839860, -119.700580, 'success', '2026-11-30 12:13:51'),
('43.130.110.130', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-29 02:48:48'),
('43.130.139.136', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-30 12:14:09'),
('43.130.141.193', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-29 02:46:53'),
('43.130.67.33', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-29 02:47:24'),
('43.131.23.154', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Aceville Pte.ltd', 50.116900, 8.683700, 'success', '2026-11-29 02:47:41'),
('43.131.36.84', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Aceville Pte.ltd', 50.116900, 8.683700, 'success', '2026-11-29 02:47:25'),
('43.131.45.213', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Aceville Pte.ltd', 50.116900, 8.683700, 'success', '2026-11-29 02:46:05'),
('43.132.214.228', 'Hong Kong', 'HK', 'Kowloon', 'Hong Kong', 'Aceville Pte.ltd', 22.319300, 114.169000, 'success', '2026-11-29 02:46:54'),
('43.133.253.253', 'South Korea', 'KR', 'Seoul', 'Seoul', 'Shenzhen Tencent Computer Systems Company Limited', 37.565800, 126.978000, 'success', '2026-11-29 02:43:48'),
('43.133.91.48', 'South Korea', 'KR', 'Seoul', 'Seoul', 'Shenzhen Tencent Computer Systems Company Limited', 37.565800, 126.978000, 'success', '2026-11-29 02:43:49'),
('43.134.56.214', 'Singapore', 'SG', 'North West', 'Singapore', 'Shenzhen Tencent Computer Systems Company Limited', 1.352080, 103.820000, 'success', '2026-11-29 02:45:52'),
('43.134.78.217', 'Singapore', 'SG', 'North West', 'Singapore', 'Shenzhen Tencent Computer Systems Company Limited', 1.352080, 103.820000, 'success', '2026-11-29 02:47:40'),
('43.134.91.35', 'Singapore', 'SG', 'North West', 'Singapore', 'Shenzhen Tencent Computer Systems Company Limited', 1.352080, 103.820000, 'success', '2026-11-29 02:46:30'),
('43.134.94.96', 'Singapore', 'SG', 'North West', 'Singapore', 'Shenzhen Tencent Computer Systems Company Limited', 1.352080, 103.820000, 'success', '2026-11-29 02:46:28'),
('43.135.142.7', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:48:47'),
('43.135.144.81', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-30 12:13:53'),
('43.135.145.117', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-30 12:13:52'),
('43.153.104.196', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:47:24'),
('43.153.123.3', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:46:50'),
('43.153.19.83', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:47:40'),
('43.153.35.128', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:48:48'),
('43.153.54.138', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:47:22'),
('43.153.54.14', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-30 12:13:51'),
('43.153.62.161', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-30 12:14:07'),
('43.153.96.233', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:46:53'),
('43.155.157.239', 'South Korea', 'KR', 'Seoul', 'Seoul', 'Shenzhen Tencent Computer Systems Company Limited', 37.565800, 126.978000, 'success', '2026-11-30 12:14:08'),
('43.156.228.27', 'Singapore', 'SG', 'North West', 'Singapore', 'Shenzhen Tencent Computer Systems Company Limited', 1.352080, 103.820000, 'success', '2026-11-29 02:46:51'),
('43.157.150.69', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-29 02:45:55'),
('43.157.175.122', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-30 12:14:08'),
('43.157.180.116', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Aceville Pte.ltd', -23.547500, -46.636100, 'success', '2026-11-30 12:14:06'),
('43.157.181.189', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-30 12:14:06'),
('43.157.188.74', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-30 12:13:53'),
('43.157.191.20', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-30 12:13:52'),
('43.157.38.131', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Shenzhen Tencent Computer Systems Company Limited', 50.116900, 8.683700, 'success', '2026-11-29 02:46:06'),
('43.157.50.58', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'Shenzhen Tencent Computer Systems Company Limited', 50.116900, 8.683700, 'success', '2026-11-29 02:45:54'),
('43.159.128.155', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:43:49'),
('43.159.140.236', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:46:06'),
('43.159.152.184', 'United States', 'US', 'California', 'Santa Clara', 'Shenzhen Tencent Computer Systems Company Limited', 37.353000, -121.954400, 'success', '2026-11-29 02:48:48'),
('43.164.133.138', 'South Korea', 'KR', 'Seoul', 'Seoul', 'Shenzhen Tencent Computer Systems Company Limited', 37.565800, 126.978000, 'success', '2026-11-29 02:46:31'),
('43.164.194.198', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-29 02:46:08'),
('43.164.197.117', 'Brazil', 'BR', 'São Paulo', 'São Paulo', 'Shenzhen Tencent Computer Systems Company Limited', -23.547500, -46.636100, 'success', '2026-11-29 02:46:29'),
('43.164.3.23', 'Thailand', 'TH', 'Bangkok', 'Bangkok', 'Shenzhen Tencent Computer Systems Company Limited', 13.755100, 100.505700, 'success', '2026-11-29 02:45:54'),
('43.165.126.130', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-30 12:13:53'),
('43.165.174.53', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Shenzhen Tencent Computer Systems Company Limited', 35.689300, 139.689900, 'success', '2026-11-29 02:46:52'),
('43.165.186.188', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Shenzhen Tencent Computer Systems Company Limited', 35.689300, 139.689900, 'success', '2026-11-30 12:14:06'),
('43.165.198.224', 'Indonesia', 'ID', 'Jakarta', 'Jakarta', 'Aceville Pte.ltd', -6.211400, 106.844600, 'success', '2026-11-29 02:47:39'),
('43.165.67.31', 'United States', 'US', 'Virginia', 'Ashburn', 'Shenzhen Tencent Computer Systems Company Limited', 39.046900, -77.490300, 'success', '2026-11-29 02:43:48'),
('43.166.131.228', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-30 12:13:54'),
('43.166.136.202', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-29 02:46:28'),
('43.166.136.24', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-29 02:48:50'),
('43.166.224.244', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-29 02:47:24'),
('43.166.242.189', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-29 02:46:05'),
('43.166.244.66', 'United States', 'US', 'Virginia', 'Ashburn', 'Aceville Pte.ltd', 39.046900, -77.490300, 'success', '2026-11-29 02:45:52'),
('43.167.157.80', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Shenzhen Tencent Computer Systems Company Limited', 35.689300, 139.689900, 'success', '2026-11-29 02:48:50'),
('43.167.232.38', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Shenzhen Tencent Computer Systems Company Limited', 35.689300, 139.689900, 'success', '2026-11-29 02:46:30'),
('45.84.228.139', 'Austria', 'AT', 'Vienna', 'Vienna', 'HostRoyale Technologies Pvt Ltd', 48.204900, 16.366200, 'success', '2026-11-29 02:48:47'),
('45.84.231.50', 'Austria', 'AT', 'Vienna', 'Vienna', 'HostRoyale Technologies Pvt Ltd', 48.204900, 16.366200, 'success', '2026-11-29 02:47:43'),
('47.236.65.119', 'Singapore', 'SG', 'North West', 'Singapore', 'Alibaba (US) Technology Co., Ltd.', 1.352080, 103.820000, 'success', '2026-11-29 02:49:07'),
('47.89.129.126', 'United States', 'US', 'Virginia', 'Henrico', 'Alibaba.com LLC', 37.431600, -78.656900, 'success', '2026-11-29 02:47:25'),
('49.51.132.100', 'Germany', 'DE', 'Hesse', 'Frankfurt am Main', 'OPHL', 50.116900, 8.683700, 'success', '2026-11-29 02:46:52'),
('49.51.183.220', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-29 02:46:51'),
('49.51.204.74', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-29 02:45:52'),
('49.51.252.146', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-29 02:46:30'),
('49.51.52.250', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-29 02:43:49'),
('49.51.72.236', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-30 12:14:07'),
('49.51.73.183', 'United States', 'US', 'California', 'Santa Clara', 'OPHL', 37.353000, -121.954400, 'success', '2026-11-29 02:49:08'),
('5.104.85.13', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:47:22'),
('5.104.85.5', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:46:29'),
('5.104.85.58', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:46:31'),
('57.141.2.33', 'United States', 'US', 'California', 'San Jose', 'Facebook, Inc.', 37.338800, -121.891600, 'success', '2026-11-29 02:46:08'),
('82.158.129.2', 'Indonesia', 'ID', 'West Java', 'Depok', 'PT INDONESIA COMNETS PLUS', -6.392100, 106.810100, 'success', '2026-11-29 02:47:23'),
('84.247.154.4', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:45:51'),
('84.247.154.5', 'Japan', 'JP', 'Tokyo', 'Tokyo', 'Contabo Asia Private Limited', 35.616400, 139.742500, 'success', '2026-11-29 02:43:48'),
('89.46.153.118', 'Germany', 'DE', 'State of Berlin', 'Berlin', 'HostRoyale Technologies Pvt Ltd', 52.520000, 13.405000, 'success', '2026-11-29 02:47:42');

-- --------------------------------------------------------

--
-- Struktur dari tabel `media_files`
--

CREATE TABLE `media_files` (
  `id` int(10) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `type` varchar(30) DEFAULT NULL,
  `size` int(10) UNSIGNED DEFAULT 0,
  `uploaded_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `menus`
--

CREATE TABLE `menus` (
  `id` int(10) UNSIGNED NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `title` varchar(100) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '#',
  `icon` varchar(60) DEFAULT NULL,
  `target` varchar(10) NOT NULL DEFAULT '_self',
  `location` varchar(20) NOT NULL DEFAULT 'main',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `menus`
--

INSERT INTO `menus` (`id`, `parent_id`, `title`, `url`, `icon`, `target`, `location`, `sort_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Beranda', '/', 'bi-house', '_self', 'main', 1, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(2, NULL, 'Profil', '/profil', 'bi-info-circle', '_self', 'main', 2, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(3, NULL, 'Pemerintahan', '/pemerintahan', 'bi-people', '_self', 'main', 3, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(4, NULL, 'Berita', '/berita', 'bi-newspaper', '_self', 'main', 4, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(5, NULL, 'Layanan', '/layanan', 'bi-file-earmark-text', '_self', 'main', 5, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(6, NULL, 'Informasi', '#', 'bi-grid', '_self', 'main', 6, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(7, 6, 'Transparansi', '/transparansi', 'bi-cash-stack', '_self', 'main', 10, 1, '2026-07-08 22:07:33', '2026-07-26 01:10:33'),
(8, NULL, 'Pengaduan', '/pengaduan', 'bi-chat-square-text', '_self', 'main', 8, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(9, NULL, 'Kontak', '/kontak', 'bi-envelope', '_self', 'main', 9, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(10, 6, 'Pengumuman', '/pengumuman', 'bi-megaphone', '_self', 'main', 1, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(11, 6, 'Agenda', '/agenda', 'bi-calendar-event', '_self', 'main', 2, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(12, 6, 'Galeri', '/galeri', 'bi-images', '_self', 'main', 3, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(13, 6, 'Statistik', '/statistik', 'bi-bar-chart', '_self', 'main', 4, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(14, 6, 'Dokumen Publik', '/dokumen', 'bi-folder2-open', '_self', 'main', 5, 1, '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(15, 6, 'UMKM & Potensi', '/umkm', 'bi-shop', '_self', 'main', 6, 1, '2026-07-08 22:07:33', '2026-07-23 17:32:27'),
(16, NULL, 'Profil Desa', '/profil', 'bi-info-circle', '_self', 'footer', 1, 1, '2026-07-08 22:07:33', '2026-07-23 18:18:23'),
(17, NULL, 'Berita', '/berita', 'bi-newspaper', '_self', 'footer', 2, 1, '2026-07-08 22:07:33', '2026-07-23 18:18:53'),
(18, NULL, 'Layanan', '/layanan', 'bi-file-earmark-text', '_self', 'footer', 3, 1, '2026-07-08 22:07:33', '2026-07-23 18:19:19'),
(19, NULL, 'Transparansi', '/transparansi', 'bi-cash-stack', '_self', 'footer', 4, 1, '2026-07-08 22:07:33', '2026-07-23 18:19:37'),
(20, NULL, 'Pengaduan', '/pengaduan', 'bi-chat-square-text', '_self', 'footer', 5, 1, '2026-07-08 22:07:33', '2026-07-23 18:19:57'),
(21, NULL, 'Dokumen', '/dokumen', 'bi-folder2-open', '_self', 'footer', 6, 1, '2026-07-08 22:07:33', '2026-07-23 18:20:48'),
(25, 3, 'Pemerintahan Desa', '/pemerintahan', 'bi-people', '_self', 'main', 1, 1, '2026-07-09 16:29:38', '2026-07-09 16:29:38'),
(26, 3, 'Struktur Organisasi (SOTK)', '/sotk', 'bi-diagram-3', '_self', 'main', 2, 1, '2026-07-09 16:29:38', '2026-07-09 16:29:38'),
(27, 6, 'SDGs Desa', '/sdgs', 'bi-globe-asia-australia', '_self', 'main', 7, 1, '2026-07-09 16:29:38', '2026-07-09 16:29:38'),
(28, 6, 'IDM', '/idm', 'bi-house', '_self', 'main', 8, 1, '2026-07-23 17:31:11', '2026-07-23 17:32:15'),
(29, 6, 'Data Bansos', '/bansos', 'bi-gift', '_self', 'main', 9, 1, '2026-07-23 17:36:08', '2026-07-23 17:37:44'),
(30, 6, 'Stunting', '/stunting', 'bi-hospital', '_self', 'main', 10, 1, '2026-07-23 17:39:43', '2026-07-23 17:39:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news`
--

CREATE TABLE `news` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `excerpt` varchar(500) DEFAULT NULL,
  `content` mediumtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `status` enum('draft','published','scheduled') NOT NULL DEFAULT 'draft',
  `published_at` datetime DEFAULT NULL,
  `views` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `allow_comments` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news`
--

INSERT INTO `news` (`id`, `title`, `slug`, `category_id`, `excerpt`, `content`, `thumbnail`, `meta_title`, `meta_description`, `status`, `published_at`, `views`, `is_featured`, `allow_comments`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Selamat Datang di Website Resmi Desa Sambi', 'selamat-datang-di-website-resmi-desa-sambi', 1, 'Website resmi Desa Sambi kini hadir sebagai pusat informasi dan layanan desa.', '<p>Selamat datang di website resmi Desa Sambi. Melalui website ini masyarakat dapat memperoleh informasi kegiatan desa, mengajukan layanan surat secara online, serta menyampaikan aspirasi dan pengaduan.</p><p><em>Ini adalah berita contoh. Silakan ubah atau hapus melalui menu Berita di panel admin.</em></p>', 'news/20261128-72d9e417f7fda566.jpg', NULL, NULL, 'published', '2026-11-28 03:44:00', 12, 1, 1, 1, 1, '2026-11-28 03:44:30', '2026-11-29 19:03:23', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_categories`
--

CREATE TABLE `news_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `news_categories`
--

INSERT INTO `news_categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Pemerintahan', 'pemerintahan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(2, 'Pembangunan', 'pembangunan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(3, 'Kegiatan Warga', 'kegiatan-warga', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(4, 'Kesehatan', 'kesehatan', '2026-07-08 22:07:33', '2026-07-08 22:07:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_comments`
--

CREATE TABLE `news_comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `news_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `content` text NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_tags`
--

CREATE TABLE `news_tags` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `news_tag_relations`
--

CREATE TABLE `news_tag_relations` (
  `news_id` int(10) UNSIGNED NOT NULL,
  `tag_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pages`
--

CREATE TABLE `pages` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `slug` varchar(200) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `meta_title` varchar(200) DEFAULT NULL,
  `meta_description` varchar(300) DEFAULT NULL,
  `template` varchar(30) NOT NULL DEFAULT 'default',
  `sort_order` int(11) NOT NULL DEFAULT 99,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `permissions`
--

CREATE TABLE `permissions` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Kelola Profil Desa', 'kelola_profil', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(2, 'Kelola Penduduk', 'kelola_penduduk', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(3, 'Import Penduduk', 'import_penduduk', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(4, 'Export Penduduk', 'export_penduduk', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(5, 'Kelola Berita', 'kelola_berita', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(6, 'Kelola Layanan', 'kelola_layanan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(7, 'Kelola Pengaduan', 'kelola_pengaduan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(8, 'Kelola Transparansi', 'kelola_transparansi', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(9, 'Kelola Dokumen', 'kelola_dokumen', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(10, 'Kelola Galeri', 'kelola_galeri', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(11, 'Kelola Tampilan Website', 'kelola_tampilan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(12, 'Kelola Musik', 'kelola_musik', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(13, 'Kelola Event Effect', 'kelola_event', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(14, 'Kelola User Admin', 'kelola_user', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(15, 'Lihat Audit & Monitoring', 'lihat_audit', '2026-07-08 22:07:33', '2026-07-26 15:34:34'),
(16, 'Kelola Data Publik', 'kelola_konten', '2026-07-26 15:34:34', '2026-07-26 15:34:34'),
(721, 'Balas Live Chat', 'balas_chat', '2026-11-24 00:15:51', '2026-11-24 00:15:51'),
(722, 'Lihat Feedback / Survei', 'lihat_feedback', '2026-11-24 00:15:51', '2026-11-24 00:15:51'),
(723, 'Lihat Statistik Kunjungan', 'lihat_kunjungan', '2026-11-24 00:15:51', '2026-11-24 00:15:51'),
(724, 'Kelola Zona Hiburan', 'kelola_hiburan', '2026-11-24 00:15:51', '2026-11-24 00:15:51'),
(845, 'Kelola Kontak Darurat', 'kelola_kontak_darurat', '2026-11-24 02:01:01', '2026-11-24 02:01:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `push_notifications`
--

CREATE TABLE `push_notifications` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `body` varchar(300) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `sent_count` int(11) NOT NULL DEFAULT 0,
  `fail_count` int(11) NOT NULL DEFAULT 0,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `push_subscriptions`
--

CREATE TABLE `push_subscriptions` (
  `id` int(10) UNSIGNED NOT NULL,
  `endpoint_hash` char(64) NOT NULL,
  `endpoint` text NOT NULL,
  `p256dh` varchar(255) DEFAULT NULL,
  `auth` varchar(100) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `push_subscriptions`
--

INSERT INTO `push_subscriptions` (`id`, `endpoint_hash`, `endpoint`, `p256dh`, `auth`, `user_agent`, `created_at`) VALUES
(1, '7d49fc96515ebc651927b4efbde467029b5398cbd347d686e81543f01a7fe8f3', 'https://web.push.apple.com/QFq5GtsWYiWPn6-f2905228x0NMtMZ1nSXxWYB86v_xoNxIfKrk9ODZJOTSUDXaueGszdj7YXUrQY_gNLi6VddCQ7-ArbPFPH8vVLgUMoXyIyV2v8Dh4yDDMbdkV9pi99Rmssjah2GQBihN_tDjCcLdbfd93K22C-vAInf--GLo', 'BKVBMo-b1iYXqVhQM3qNLUZtF6eqaEVS2RkNuiTCOsHT0tGAqQOhF6CC5laGM1P70vK9KzlGZWNjjpyla2LmWJM', '6NFS8ZR2361SHwxNHuaQQQ', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', '2026-11-28 15:57:36');

-- --------------------------------------------------------

--
-- Struktur dari tabel `regions`
--

CREATE TABLE `regions` (
  `id` int(10) UNSIGNED NOT NULL,
  `type` enum('dusun','rw','rt') NOT NULL,
  `name` varchar(100) NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `kepala` varchar(150) DEFAULT NULL,
  `latitude` varchar(30) DEFAULT NULL,
  `longitude` varchar(30) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `request_rate_limits`
--

CREATE TABLE `request_rate_limits` (
  `bucket_key` char(64) NOT NULL,
  `endpoint` varchar(100) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `window_start` datetime NOT NULL,
  `hits` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `request_rate_limits`
--

INSERT INTO `request_rate_limits` (`bucket_key`, `endpoint`, `ip_address`, `window_start`, `hits`, `updated_at`) VALUES
('0a062da6b7b52e362047a1cdecbbbc6d355e70e4fa5e8d33a24b95370dd28db0', 'api:chat_poll', '38.128.66.22', '2026-11-30 11:24:00', 13, '2026-11-30 11:24:40'),
('0e2d1f4c9033531287ccbe5781a9c4ccbb31f189034a954fe98ae10db6608d1a', 'api:device_heartbeat', '103.172.70.33', '2026-11-30 14:10:00', 1, '2026-11-30 14:10:00'),
('2f2d0750babfa06f8ff1c53497e505edb67c4ae07d64b427860832b9c954a7d2', 'api:chat_invite', '5.104.80.118', '2026-11-29 19:03:00', 3, '2026-11-29 19:03:09'),
('3330e056ba517d7273060303ef828d484dc70304f499a5c23d27992c2cfc6b09', 'api:chat_start', '103.172.70.33', '2026-11-30 11:20:00', 1, '2026-11-30 11:29:08'),
('339a4d8c79b6ff869d77b3a2297bd7ed48bb9a1c8b103718a5a522116ae91e8d', 'form:layanan', '103.172.70.33', '2026-11-29 02:30:00', 1, '2026-11-29 02:31:31'),
('3db2b3485a04b3a483deca14a46cefbdf327dbc33afb4d08acf2d1643be700dd', 'api:chat_send', '38.128.66.22', '2026-11-30 11:19:00', 1, '2026-11-30 11:19:47'),
('4b22cabc3ebe6a48ebe0788748b756feb099540aa5619e6d02852e29097b2633', 'api:chat_poll', '103.172.70.33', '2026-11-30 11:29:00', 6, '2026-11-30 11:29:21'),
('636a63bfab3c72b990f611272b0be6e634e6e16cf180606cf88cc37dd39ccf34', 'api:chat_start', '38.128.66.22', '2026-11-30 11:10:00', 1, '2026-11-30 11:19:40'),
('65eea41fe2495e6faa14e4e460c6601b1c55259e98624003bed47a00f94cf828', 'api:chat_typing', '38.128.66.22', '2026-11-30 11:19:00', 1, '2026-11-30 11:19:47'),
('73e40c8ab59a274d081c2257638f6343b0097f655128ebe5e62136063d7fbdac', 'api:chat_read', '103.172.70.33', '2026-11-30 11:29:00', 6, '2026-11-30 11:29:21'),
('7a81d26433150976798e72cc67d4e8e28d31019398d93f0a57d2934c9907959d', 'api:push_subscribe', '103.172.70.33', '2026-11-30 14:00:00', 1, '2026-11-30 14:01:53'),
('8fa6d6512a70d5aabdbc4a586d70dd37735bf411d87c28a80141090b26b8ff3c', 'api:chat_invite', '169.197.142.208', '2026-11-30 11:56:00', 1, '2026-11-30 11:56:21'),
('92a5b5fb8ada87bb9089b3b3c3e657e830486521a184650874ba6b4bbe1e51b3', 'api:device_heartbeat', '169.197.142.208', '2026-11-30 11:56:00', 1, '2026-11-30 11:56:21'),
('a4f9360ffe5833e65d2b1479b7d23e60e5b2390190d203cfcd4c80994c03f61c', 'api:chat_invite', '38.128.66.22', '2026-11-30 11:43:00', 1, '2026-11-30 11:43:17'),
('a7b5ffd2743f4600489f92f5cd3e128cc9f034ce53b7595738aa86595ba56dd0', 'api:chat_invite', '103.23.200.50', '2026-11-30 08:18:00', 1, '2026-11-30 08:18:42'),
('be8572cfec1225ed90262c98b786aef6604d40728abef51a2001b90737dbd130', 'api:device_heartbeat', '38.128.66.22', '2026-11-30 11:43:00', 2, '2026-11-30 11:43:17'),
('ce647f4573980593459585a5e0c0bbf507318767e38ffcc7be17f1012f931850', 'form:pengaduan', '103.172.70.33', '2026-11-29 02:30:00', 1, '2026-11-29 02:39:31'),
('d7bbbeeb2b92bb3baec8a06e1da21a1c8e2185468336ffc1a728ca6530527555', 'api:chat_send', '103.172.70.33', '2026-11-30 11:29:00', 1, '2026-11-30 11:29:12'),
('dc05597d1eb6ae9f113c089772ad4a01ce753440db4f80bde6b0f1378372814c', 'api:device_heartbeat', '5.104.80.118', '2026-11-29 19:03:00', 1, '2026-11-29 19:03:01'),
('dc2351f020631232e42da09341cd947f4e985581bf8aa23d83764da8c1dfde50', 'api:device_heartbeat', '82.158.129.2', '2026-11-28 22:21:00', 3, '2026-11-28 22:21:53'),
('de6fb346019d54ce5656de4229d64ff4dafc3ed57551f253870cc81cc6918670', 'api:chat_read', '38.128.66.22', '2026-11-30 11:20:00', 6, '2026-11-30 11:20:14'),
('dec8c9daa8fe145243e04380b6175f4c24063036a108b0af9a97e7aace056117', 'api:chat_typing', '103.172.70.33', '2026-11-30 11:29:00', 1, '2026-11-30 11:29:11'),
('e9de8e4e43ad8aeb1c50c5d0cad170bb68b94a59f911f2287e88a7af330ddc37', 'api:chat_invite', '103.172.70.33', '2026-11-30 14:10:00', 1, '2026-11-30 14:10:00'),
('eec79db7c7538dc713e0b80bae9e483196faff138d7565c562c2d9dedd45bb65', 'form:layanan', '82.158.129.2', '2026-11-28 22:20:00', 1, '2026-11-28 22:21:50'),
('f88f7c00dc8e689e37a8cc1c8bfc09de2ea758d425052ea9880d10abb1454ec9', 'api:chat_invite', '82.158.129.2', '2026-11-28 22:21:00', 11, '2026-11-28 22:21:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `residents`
--

CREATE TABLE `residents` (
  `id` int(10) UNSIGNED NOT NULL,
  `nik` char(16) NOT NULL,
  `no_kk` char(16) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `tempat_lahir` varchar(100) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL DEFAULT 'L',
  `agama` varchar(30) DEFAULT NULL,
  `pendidikan` varchar(60) DEFAULT NULL,
  `pekerjaan` varchar(100) DEFAULT NULL,
  `status_perkawinan` varchar(30) DEFAULT NULL,
  `hubungan_keluarga` varchar(40) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `dusun_id` int(10) UNSIGNED DEFAULT NULL,
  `rw_id` int(10) UNSIGNED DEFAULT NULL,
  `rt_id` int(10) UNSIGNED DEFAULT NULL,
  `status_penduduk` enum('hidup','meninggal','pindah','tidak_aktif') NOT NULL DEFAULT 'hidup',
  `no_hp` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `residents`
--

INSERT INTO `residents` (`id`, `nik`, `no_kk`, `nama`, `tempat_lahir`, `tanggal_lahir`, `jenis_kelamin`, `agama`, `pendidikan`, `pekerjaan`, `status_perkawinan`, `hubungan_keluarga`, `alamat`, `dusun_id`, `rw_id`, `rt_id`, `status_penduduk`, `no_hp`, `email`, `keterangan`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '2222222222222222', '1111111111111111', 'Suharsi', NULL, NULL, 'P', NULL, NULL, NULL, NULL, 'Kepala Keluarga', NULL, NULL, NULL, NULL, 'hidup', NULL, NULL, NULL, 2, 2, '2026-11-28 12:59:22', '2026-11-28 12:59:41', NULL),
(2, '3173060507040009', '1111111111111111', 'Arko Yodha Utama', 'Sragen', '2004-07-05', 'L', 'Kristen', 'S1', 'IT dev', 'Belum Kawin', 'Anak', 'basan sambirejo sragen', NULL, NULL, NULL, 'hidup', '+6282112578358', 'cloczkingsz@gmail.com', NULL, 2, 2, '2026-11-28 12:59:56', '2026-11-28 13:02:19', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `roles`
--

INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'super-admin', 'Akses penuh seluruh sistem', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(2, 'Admin Desa', 'admin-desa', 'Mengelola hampir seluruh konten desa', '2026-07-08 22:07:33', '2026-11-28 12:47:46'),
(3, 'Pemdes', 'operator-penduduk', 'Mengelola data penduduk, keluarga, wilayah', '2026-07-08 22:07:33', '2026-07-26 17:54:37'),
(4, 'Operator Berita', 'operator-berita', 'Mengelola berita, pengumuman, agenda', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(5, 'Operator Layanan', 'operator-layanan', 'Mengelola layanan & pengaduan', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(6, 'Operator Keuangan', 'operator-keuangan', 'Mengelola transparansi & dokumen', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(7, 'Operator Galeri', 'operator-galeri', 'Mengelola galeri & album', '2026-07-08 22:07:33', '2026-07-08 22:07:33'),
(8, 'Viewer', 'viewer', 'Hanya melihat dashboard', '2026-07-08 22:07:33', '2026-07-08 22:07:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(2, 5),
(2, 6),
(2, 7),
(2, 8),
(2, 9),
(2, 10),
(2, 16),
(2, 721);

-- --------------------------------------------------------

--
-- Struktur dari tabel `screenshot_attempts`
--

CREATE TABLE `screenshot_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `path` varchar(255) DEFAULT NULL,
  `method` varchar(30) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `device` varchar(20) DEFAULT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(30) DEFAULT NULL,
  `country` varchar(80) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `screenshot_attempts`
--

INSERT INTO `screenshot_attempts` (`id`, `ip_address`, `path`, `method`, `user_agent`, `device`, `browser`, `os`, `country`, `city`, `created_at`) VALUES
(1, '103.172.70.33', '/', 'Quick-visibility (1341ms)', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', NULL, NULL, '2026-11-28 04:03:44'),
(2, '103.172.70.33', '/', 'Quick-visibility (786ms)', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', NULL, NULL, '2026-11-28 04:03:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `screenshot_chat_targets`
--

CREATE TABLE `screenshot_chat_targets` (
  `attempt_id` bigint(20) UNSIGNED NOT NULL,
  `session_key` char(64) NOT NULL,
  `visitor_token` char(64) DEFAULT NULL,
  `ip_address` varchar(45) NOT NULL,
  `room_id` char(36) DEFAULT NULL,
  `invite_pending` tinyint(1) NOT NULL DEFAULT 0,
  `claimed_at` datetime DEFAULT NULL,
  `last_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `screenshot_chat_targets`
--

INSERT INTO `screenshot_chat_targets` (`attempt_id`, `session_key`, `visitor_token`, `ip_address`, `room_id`, `invite_pending`, `claimed_at`, `last_seen_at`, `created_at`, `updated_at`) VALUES
(1, '645e052240d92f6ba36f0e8b4af16c520883abb5e15ee2e04c5219812e3d1285', '38ada67e4e61f063c92843ef95776385dfa980f1afbcc35cb6e193ae7632df83', '103.172.70.33', NULL, 0, NULL, '2026-11-28 04:03:44', '2026-11-28 04:03:44', '2026-11-28 04:03:44'),
(2, '645e052240d92f6ba36f0e8b4af16c520883abb5e15ee2e04c5219812e3d1285', '38ada67e4e61f063c92843ef95776385dfa980f1afbcc35cb6e193ae7632df83', '103.172.70.33', NULL, 0, NULL, '2026-11-28 04:03:46', '2026-11-28 04:03:46', '2026-11-28 04:03:46');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sdgs_scores`
--

CREATE TABLE `sdgs_scores` (
  `id` int(10) UNSIGNED NOT NULL,
  `goal_number` tinyint(3) UNSIGNED NOT NULL,
  `title` varchar(150) NOT NULL,
  `color` varchar(10) NOT NULL DEFAULT '#12649e',
  `icon` varchar(60) DEFAULT 'bi-globe-asia-australia',
  `score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `security_rate_limits`
--

CREATE TABLE `security_rate_limits` (
  `bucket_hash` char(64) NOT NULL,
  `hit_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `reset_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `services`
--

CREATE TABLE `services` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` mediumtext DEFAULT NULL,
  `requirements` text DEFAULT NULL,
  `flow` text DEFAULT NULL,
  `duration` varchar(80) DEFAULT NULL,
  `fee` varchar(80) DEFAULT NULL,
  `template` mediumtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `services`
--

INSERT INTO `services` (`id`, `name`, `slug`, `description`, `requirements`, `flow`, `duration`, `fee`, `template`, `is_active`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Surat Keterangan Domisili', 'surat-keterangan-domisili', '<p>Surat keterangan yang menyatakan bahwa seseorang benar berdomisili di wilayah desa.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW', 'Ajukan permohonan online atau datang ke kantor desa\nVerifikasi berkas oleh petugas\nPenandatanganan oleh kepala desa\nSurat selesai dan dapat diambil', '1 hari kerja', 'Gratis', 'SURAT KETERANGAN DOMISILI\n\nYang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:\n\nNama : {nama}\nNIK : {nik}\nAlamat : {alamat}\n\nAdalah benar warga yang berdomisili di wilayah kami. Surat ini dibuat untuk keperluan: {keperluan}.\n\nNomor Surat: {nomor_surat}\nTanggal: {tanggal}', 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(2, 'Surat Keterangan Usaha', 'surat-keterangan-usaha', '<p>Surat keterangan bagi warga yang memiliki usaha untuk keperluan permodalan atau perizinan.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW\nFoto tempat usaha', 'Ajukan permohonan\nVerifikasi dan survei singkat\nPenandatanganan\nSurat selesai', '1-2 hari kerja', 'Gratis', 'SURAT KETERANGAN USAHA\n\nYang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:\n\nNama : {nama}\nNIK : {nik}\nAlamat : {alamat}\n\nAdalah benar memiliki usaha sebagaimana keperluan: {keperluan}.\n\nNomor Surat: {nomor_surat}\nTanggal: {tanggal}', 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(3, 'Surat Pengantar KTP', 'surat-pengantar-ktp', '<p>Surat pengantar untuk pembuatan atau perpanjangan KTP elektronik.</p>', 'Fotokopi KK\nSurat pengantar RT/RW', 'Ajukan permohonan\nVerifikasi data kependudukan\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(4, 'Surat Pengantar KK', 'surat-pengantar-kk', '<p>Surat pengantar pembuatan atau perubahan Kartu Keluarga.</p>', 'Fotokopi KTP\nKK lama (jika perubahan)\nSurat pengantar RT/RW\nBuku nikah (jika KK baru)', 'Ajukan permohonan\nVerifikasi data\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(5, 'Surat Keterangan Tidak Mampu', 'surat-keterangan-tidak-mampu', '<p>Surat keterangan untuk keperluan beasiswa, keringanan biaya kesehatan, dan bantuan sosial.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW', 'Ajukan permohonan\nVerifikasi kondisi oleh petugas\nPenandatanganan\nSurat selesai', '1-2 hari kerja', 'Gratis', 'SURAT KETERANGAN TIDAK MAMPU\n\nYang bertanda tangan di bawah ini Kepala Desa, menerangkan bahwa:\n\nNama : {nama}\nNIK : {nik}\nAlamat : {alamat}\n\nAdalah benar warga kami yang tergolong keluarga kurang mampu. Surat dibuat untuk keperluan: {keperluan}.\n\nNomor Surat: {nomor_surat}\nTanggal: {tanggal}', 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(6, 'Surat Keterangan Kelahiran', 'surat-keterangan-kelahiran', '<p>Surat keterangan kelahiran sebagai dasar pengurusan akta kelahiran.</p>', 'Surat keterangan lahir dari bidan/RS\nFotokopi KTP orang tua\nFotokopi KK\nFotokopi buku nikah', 'Ajukan permohonan\nVerifikasi berkas\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(7, 'Surat Keterangan Kematian', 'surat-keterangan-kematian', '<p>Surat keterangan kematian untuk pengurusan akta kematian dan administrasi lainnya.</p>', 'Surat keterangan dari RS/pernyataan keluarga\nFotokopi KTP almarhum\nFotokopi KK', 'Ajukan permohonan\nVerifikasi\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(8, 'Surat Keterangan Pindah', 'surat-keterangan-pindah', '<p>Surat pengantar pindah domisili keluar wilayah desa.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW', 'Ajukan permohonan\nVerifikasi\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(9, 'Surat Keterangan Belum Menikah', 'surat-keterangan-belum-menikah', '<p>Surat keterangan status belum menikah untuk berbagai keperluan.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW\nMaterai', 'Ajukan permohonan\nVerifikasi\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(10, 'Surat Pengantar Nikah', 'surat-pengantar-nikah', '<p>Surat pengantar nikah (N1-N4) untuk pendaftaran ke KUA.</p>', 'Fotokopi KTP calon pengantin\nFotokopi KK\nSurat pengantar RT/RW\nPas foto', 'Ajukan permohonan\nVerifikasi data\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(11, 'Surat Keterangan Ahli Waris', 'surat-keterangan-ahli-waris', '<p>Surat keterangan ahli waris untuk pengurusan harta peninggalan.</p>', 'Fotokopi KTP seluruh ahli waris\nFotokopi KK\nSurat kematian\nSaksi 2 orang', 'Ajukan permohonan\nVerifikasi dan musyawarah keluarga\nPenandatanganan saksi & kepala desa\nSurat selesai', '2-3 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(12, 'Surat Keterangan Kehilangan', 'surat-keterangan-kehilangan', '<p>Surat keterangan kehilangan dokumen atau barang.</p>', 'Fotokopi KTP\nKronologi kehilangan', 'Ajukan permohonan\nVerifikasi\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL),
(13, 'Surat Pengantar Lainnya', 'surat-pengantar-lainnya', '<p>Surat pengantar untuk keperluan lain yang membutuhkan pengantar desa.</p>', 'Fotokopi KTP\nFotokopi KK\nSurat pengantar RT/RW', 'Ajukan permohonan\nVerifikasi\nSurat selesai', '1 hari kerja', 'Gratis', NULL, 1, NULL, '2026-07-08 22:07:33', '2026-07-08 22:07:33', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(10) UNSIGNED NOT NULL,
  `ticket` varchar(30) NOT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `nik` char(16) NOT NULL,
  `nama` varchar(150) NOT NULL,
  `no_hp` varchar(20) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `keperluan` text DEFAULT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` enum('baru','diproses','selesai','ditolak') NOT NULL DEFAULT 'baru',
  `admin_note` text DEFAULT NULL,
  `letter_number` varchar(80) DEFAULT NULL,
  `processed_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL,
  `delivery_mode` varchar(10) DEFAULT NULL,
  `letter_file` varchar(255) DEFAULT NULL,
  `letter_mime` varchar(40) DEFAULT NULL,
  `letter_token_hash` char(64) DEFAULT NULL,
  `letter_expires_at` datetime DEFAULT NULL,
  `letter_downloads` int(11) NOT NULL DEFAULT 0,
  `letter_sent_at` datetime DEFAULT NULL,
  `verify_code` varchar(24) DEFAULT NULL,
  `tte_signed` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `service_requests`
--

INSERT INTO `service_requests` (`id`, `ticket`, `service_id`, `nik`, `nama`, `no_hp`, `alamat`, `keperluan`, `attachment`, `status`, `admin_note`, `letter_number`, `processed_by`, `created_at`, `updated_at`, `deleted_at`, `delivery_mode`, `letter_file`, `letter_mime`, `letter_token_hash`, `letter_expires_at`, `letter_downloads`, `letter_sent_at`, `verify_code`, `tte_signed`) VALUES
(1, 'LYN-261128-5DD7D', 8, '1234123412341231', 'Dita', '6285229390711', 'Selo', 'Cape nyoba web terus pengen pindah', 'requests/20261128-168fe16db984d0cd.jpg', 'baru', NULL, NULL, NULL, '2026-11-28 22:21:51', '2026-11-29 02:29:15', '2026-11-29 02:29:15', NULL, NULL, NULL, NULL, NULL, 0, NULL, '827B5AA3EBE3', 0),
(2, 'LYN-261129-496A9', 7, '3173060507040009', 'Arko Yodhas', '6285701919766', 'Bulu, Desa Sambi, Kec. Sambirejo, Kabupaten Sragen, Jawa Tengah 57293', 'membuat surat', NULL, 'selesai', NULL, '001/DS/11/2026', 1, '2026-11-29 02:31:31', '2026-11-30 03:06:58', NULL, 'wa', NULL, NULL, 'fb559b95e24079d25616c790ae27f1d41298af5169deed34c5b1d828f80784f1', '2026-11-30 02:35:04', 1, '2026-11-29 02:35:04', 'B9FB4F1FDE18', 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `service_requirements`
--

CREATE TABLE `service_requirements` (
  `id` int(10) UNSIGNED NOT NULL,
  `service_id` int(10) UNSIGNED NOT NULL,
  `requirement` varchar(255) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `site_settings`
--

INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `created_at`, `updated_at`) VALUES
(1, 'village_name', 'Desa Sambi', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(2, 'village_tagline', 'Pusat Informasi & Pelayanan Digital Desa🏡', '2026-11-28 04:00:35', '2026-11-28 12:14:03'),
(3, 'village_description', 'Website resmi Pemerintah Desa Sambi. Portal informasi, layanan administrasi, transparansi anggaran, dan aspirasi masyarakat desa.', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(4, 'address', 'Bulu, Desa Sambi, Kec. Sambirejo, Kabupaten Sragen, Jawa Tengah 57293', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(5, 'kecamatan', 'Sambirejo', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(6, 'kabupaten', 'Sragen', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(7, 'provinsi', 'Jawa Tengah', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(8, 'kode_pos', '57293', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(9, 'phone', '082112578358', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(10, 'whatsapp', '082112578258', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(11, 'email', 'desasambi123@gmail.com', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(12, 'jam_pelayanan', 'Senin - Jumat: 08.00 - 15.00 WIB', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(13, 'logo', 'branding/20261128-0e4dcc7895d79d2a.png', '2026-11-28 04:00:35', '2026-11-28 17:12:42'),
(14, 'favicon', 'branding/20261128-2bb940f685bb719c.png', '2026-11-28 04:00:35', '2026-11-28 17:12:43'),
(15, 'hero_image', 'branding/20261128-1b4fe7c23263afea.jpg', '2026-11-28 04:00:35', '2026-11-28 17:12:43'),
(16, 'map_lat', '-7.489915026598839', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(17, 'map_lng', '111.11921988867786', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(18, 'map_zoom', '14', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(19, 'facebook', 'https://www.facebook.com/pemdes.sambi', '2026-11-28 04:00:35', '2026-11-28 17:16:52'),
(20, 'instagram', 'https://www.instagram.com/pemdes_sambi', '2026-11-28 04:00:35', '2026-11-28 17:16:52'),
(21, 'youtube', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(22, 'twitter', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(23, 'tiktok', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(24, 'kepala_desa_nama', 'Kresna Widya Permana, S.T', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(25, 'kepala_desa_foto', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(26, 'sambutan', 'Assalamualaikum warahmatullahi wabarakatuh. Selamat datang di website resmi Desa Sambi. Website ini kami hadirkan sebagai wujud keterbukaan informasi publik serta untuk mempermudah pelayanan administrasi bagi seluruh warga. (Teks contoh — silakan ubah melalui menu Pengaturan.)', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(27, 'luas_wilayah', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(28, 'primary_color', '#3d9bff', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(29, 'secondary_color', '#1486ff', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(30, 'accent_color', '#e8b44c', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(31, 'font_heading', 'Nunito', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(32, 'font_body', 'Nunito', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(33, 'layout_style', '3d-premium', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(34, 'card_radius', '18', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(35, 'button_style', 'pill', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(36, 'navbar_style', 'glass', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(37, 'footer_style', 'light', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(38, 'default_theme', 'light', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(39, 'photo_protection', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(40, 'photo_watermark', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(41, 'watermark_text', 'Desa Sambi', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(42, 'home_sections', 'stats,sambutan,perangkat,pengumuman,agenda,layanan,banner,galeri,umkm,potensi,transparansi,berita,social,peta', '2026-11-28 04:00:35', '2026-11-28 17:15:10'),
(43, 'comments_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(44, 'comment_moderation', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(45, 'music_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(46, 'meta_title', 'Desa Sambi - Website Resmi Pemerintah Desa', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(47, 'meta_description', 'Website resmi Desa Sambi, Kabupaten Sragen. Informasi, layanan administrasi, dan transparansi desa.', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(48, 'og_image', 'branding/20261128-862a477e1fe06930.jpg', '2026-11-28 04:00:35', '2026-11-28 17:11:59'),
(49, 'bgfx_enabled', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(50, 'bgfx_density', 'rendah', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(51, 'screenshot_protection', '0', '2026-11-28 04:00:35', '2026-11-28 17:17:22'),
(52, 'hero_video_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(53, 'hero_video', 'video/20261122-5abc62e7bb525b56.mp4', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(54, 'livechat_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(55, 'livechat_wa_notify', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(56, 'screenshot_mode', 'normal', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(57, 'webnotif_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(58, 'webnotif_berita', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(59, 'webnotif_pengumuman', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(60, 'webnotif_agenda', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(61, 'webnotif_limit', '3', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(62, 'webnotif_popup', '0', '2026-11-28 04:00:35', '2026-11-28 17:18:38'),
(63, 'webnotif_popup_important', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(64, 'asset_version', '20260727-entertainment-local-white', '2026-11-28 04:00:35', '2026-11-28 19:35:11'),
(65, 'vapid_public', 'BMlk3tI_DUwjzzdhoKMFcjMEt_tHuKvnRpnpT5jrGXnoMJoCKvhmfscmiksUFCmF_UuxFRX850zglFEPFkjf-hc', '2026-11-28 04:00:35', '2026-11-28 04:00:59'),
(66, 'vapid_private', '-----BEGIN PRIVATE KEY-----\nMIGHAgEAMBMGByqGSM49AgEGCCqGSM49AwEHBG0wawIBAQQgj+xqSJbfqzO7HP2f\nJerY9EFDD+rELIwlJV4H0kSdPJihRANCAATJZN7SPw1MI883YaCjBXIzBLf7R7ir\n50aZ6U+Y6xl56DCaAir4Zn7HJopLFBQphf1LsRUV/OdM4JRRDxZI3/oX\n-----END PRIVATE KEY-----\n', '2026-11-28 04:00:35', '2026-11-28 04:00:59'),
(67, 'fonnte_enabled', '1', '2026-11-28 04:00:35', '2026-11-29 02:28:06'),
(68, 'fonnte_token', 'y6uvFhe2X9c6NjkGMqPk', '2026-11-28 04:00:35', '2026-11-29 02:27:19'),
(69, 'wa_admin_number', '082112578358', '2026-11-28 04:00:35', '2026-11-29 02:30:20'),
(70, 'wa_notify_applicant', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(71, 'wa_notify_admin', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(72, 'feedback_enabled', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(73, 'feedback_delay_seconds', '120', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(74, 'feedback_intro', 'Bantu kami memperbaiki layanan desa dengan mengisi survei singkat berikut. Terima kasih!', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(75, 'music_url', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(76, 'music_button_visible', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(77, 'music_autoplay', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(78, 'screenshot_wa_notify', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(79, 'screenshot_wa_threshold', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(80, 'hero_style', 'classic', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(81, 'hero_elements', 'stars,clouds,birds,hills,fireflies,badge,tagline,buttons', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(82, 'hero_buttons', 'profil,layanan,berita,pengaduan,statistik,galeri,idm,transparansi,galeri', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(83, 'pwa_name', 'Desa Sambi', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(84, 'pwa_short_name', 'Desa Sambi', '2026-11-28 04:00:35', '2026-11-28 12:49:10'),
(85, 'pwa_description', 'Aplikasi layanan Desa Sambi', '2026-11-28 04:00:35', '2026-11-28 12:49:10'),
(86, 'pwa_theme_color', '#3d9bff', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(87, 'pwa_bg_color', '#ffffff', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(88, 'pwa_icon_192', 'pwa/20261128-91cdad6d622f0bbd.png', '2026-11-28 04:00:35', '2026-11-28 12:49:10'),
(89, 'pwa_icon_512', 'pwa/20261128-a3d98101fe2fab3a.png', '2026-11-28 04:00:35', '2026-11-28 12:49:11'),
(90, 'button_color', '#64748b', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(91, 'verify_color', '#00d688', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(92, 'face_login_enabled', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(93, 'home_social_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(94, 'home_social_title', 'Media Sosial Desa', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(95, 'home_social_items', 'https://www.instagram.com/p/DGM1DslyOq0/?utm_source=ig_web_copy_link&jplx=MzRlODBiNWFlZA==&avpt=MzRlODBiNWFlZA==', '2026-11-28 04:00:35', '2026-11-28 17:15:10'),
(96, 'verify_icon', 'bi-shield-check', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(97, 'verify_logo', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(98, 'button_floating_color', '#64748b', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(99, 'btn_hero_primary_color', '#e8b44c', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(100, 'btn_section_cta_color', '#0284c7', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(101, 'btn_livechat_color', '#0f766e', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(102, 'btn_feedback_color', '#7c3aed', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(103, 'btn_backtotop_color', '#e8b44c', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(104, 'btn_bell_color', '#ea580c', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(105, 'btn_notif_toast_color', '#0284c7', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(106, 'btn_install_color', '#16a34a', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(107, 'livechat_message_limit', '15', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(108, 'livechat_rate_minutes', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(109, 'entertainment_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(110, 'entertainment_quiz_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(111, 'entertainment_memory_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(112, 'entertainment_puzzle_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(113, 'entertainment_wheel_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(114, 'entertainment_leaderboard_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(115, 'entertainment_retention', 'permanent', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(116, 'entertainment_activity_points_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(117, 'entertainment_poll_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(118, 'entertainment_story_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(119, 'entertainment_facts_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(120, 'entertainment_profile_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(121, 'entertainment_daily_box_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(122, 'population_sync_version', '20260726_population_crud_v1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(123, 'performance_schema_version', '2026.07.27-2', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(124, 'face_descriptor_encryption_version', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(125, 'maintenance_mode', '0', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(126, 'maintenance_message', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(127, 'maintenance_until', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(128, 'wa_route_chat', '', '2026-11-28 04:00:35', '2026-11-29 02:30:07'),
(129, 'wa_route_surat', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(130, 'wa_route_aduan', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(131, 'wa_route_kontak', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(132, 'wa_route_feedback', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(133, 'wa_route_keamanan', '', '2026-11-28 04:00:35', '2026-11-29 02:30:07'),
(134, 'hero_layer_sky', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(135, 'hero_layer_hills', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(136, 'hero_layer_village', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(137, 'hero_diorama_image', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(138, 'siaga_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(139, 'siaga_label', 'Kontak Darurat', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(140, 'btn_siaga_color', '#dc2626', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(141, 'home_banner_enabled', '1', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(142, 'ig_access_token', 'EAAlDJVyS5DYBTHFw7MYZBthza2Fg4HPpYpYOC2JZCisZBoCUOfn9Ky5yvqdzEwXMklkMzW6WKX3IZB4lZApLWcyitEanmlZCAlN4luN0ZChmxFcYOarrqW6gqXXQPZAZBThmkfZC8jVZByJyCmvTQ66E0SKd3ijq3S0WRmVppxGdczoYLtehDTl2ZAUNZBEajI39p', '2026-11-28 04:00:35', '2026-11-28 14:07:13'),
(143, 'ig_user_id', '17841401937692340', '2026-11-28 04:00:35', '2026-11-28 14:07:13'),
(144, 'ig_autopost', '0', '2026-11-28 04:00:35', '2026-11-28 14:07:13'),
(145, 'ig_caption_template', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(146, 'tte_signer_name', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(147, 'tte_signer_title', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(148, 'tte_stamp_image', '', '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(153, 'livechat_schema_version', '2', '2026-11-28 04:02:08', '2026-11-28 04:02:08'),
(292, 'entertainment_schema_version', '6', '2026-11-28 19:35:11', '2026-11-28 19:35:11');

-- --------------------------------------------------------

--
-- Struktur dari tabel `sotk_items`
--

CREATE TABLE `sotk_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(150) NOT NULL,
  `parent_id` int(10) UNSIGNED DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `level` tinyint(3) UNSIGNED NOT NULL DEFAULT 3,
  `sort_order` int(11) NOT NULL DEFAULT 99,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `stunting_data`
--

CREATE TABLE `stunting_data` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_inisial` varchar(20) NOT NULL COMMENT 'inisial saja, mis: A.R.',
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `rt` varchar(5) DEFAULT NULL,
  `rw` varchar(5) DEFAULT NULL,
  `tinggi_cm` decimal(5,2) DEFAULT 0.00,
  `berat_kg` decimal(5,2) DEFAULT 0.00,
  `status` enum('normal','pendek','sangat_pendek','beresiko') NOT NULL DEFAULT 'normal',
  `tindakan` varchar(255) DEFAULT NULL,
  `tanggal_pemeriksaan` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `umkm_products`
--

CREATE TABLE `umkm_products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(200) NOT NULL,
  `owner` varchar(150) DEFAULT NULL,
  `category` varchar(80) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` varchar(80) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `whatsapp` varchar(20) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `maps_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `username` varchar(60) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL DEFAULT 8,
  `phone` varchar(30) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `password`, `role_id`, `phone`, `photo`, `is_active`, `must_change_password`, `remember_token`, `reset_token`, `reset_expires`, `failed_attempts`, `locked_until`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Admin Desa', 'arko', 'cloczkingsz@gmail.com', '$2y$10$8gETDO0XMFt2U3Fdix1IPuVirRVpYJ536i9mODoUK8x/AyE4CTnzC', 1, '6282112578358', NULL, 1, 0, NULL, NULL, NULL, 0, NULL, '2026-11-30 11:58:58', '2026-11-28 03:44:30', '2026-11-30 11:58:58'),
(2, 'Laras', 'laras', 'laras@gmail.com', '$2y$10$WSXorgdHRgIrSwOoSWwYI.SCIreBU8RAzrJvnh/RvSQpMXew1j9a6', 2, '082112578358', NULL, 1, 0, NULL, NULL, NULL, 0, NULL, '2026-11-28 12:45:33', '2026-11-28 12:44:29', '2026-11-28 12:45:33');

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_permissions`
--

CREATE TABLE `user_permissions` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `permission_id` int(10) UNSIGNED NOT NULL,
  `effect` enum('allow','deny') NOT NULL DEFAULT 'allow',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `role_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(1, 1),
(2, 2);

-- --------------------------------------------------------

--
-- Struktur dari tabel `village_officials`
--

CREATE TABLE `village_officials` (
  `id` int(10) UNSIGNED NOT NULL,
  `nama` varchar(150) NOT NULL,
  `jabatan` varchar(120) NOT NULL,
  `kategori` varchar(30) NOT NULL DEFAULT 'pemerintah',
  `foto` varchar(255) DEFAULT NULL,
  `pendidikan` varchar(80) DEFAULT NULL,
  `masa_jabatan` varchar(60) DEFAULT NULL,
  `kontak` varchar(60) DEFAULT NULL,
  `tugas` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 99,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_on_home` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `village_officials`
--

INSERT INTO `village_officials` (`id`, `nama`, `jabatan`, `kategori`, `foto`, `pendidikan`, `masa_jabatan`, `kontak`, `tugas`, `sort_order`, `is_active`, `show_on_home`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Kresna Widya Permana, S.T', 'Kepala Desa', 'pemerintah', NULL, NULL, NULL, NULL, NULL, 1, 1, 1, '2026-11-28 03:44:30', '2026-11-28 03:44:30', NULL),
(2, 'Nama Sekretaris Desa', 'Sekretaris Desa', 'pemerintah', NULL, NULL, NULL, NULL, NULL, 2, 1, 1, '2026-11-28 03:44:30', '2026-11-28 03:44:30', NULL),
(3, 'Nama Kaur Keuangan', 'Kaur Keuangan', 'pemerintah', NULL, NULL, NULL, NULL, NULL, 3, 1, 1, '2026-11-28 03:44:30', '2026-11-28 03:44:30', NULL),
(4, 'Nama Kasi Pemerintahan', 'Kasi Pemerintahan', 'pemerintah', NULL, NULL, NULL, NULL, NULL, 4, 1, 0, '2026-11-28 03:44:30', '2026-11-28 03:44:30', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `village_potentials`
--

CREATE TABLE `village_potentials` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(200) NOT NULL,
  `category` varchar(30) NOT NULL DEFAULT 'lainnya',
  `description` mediumtext DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `village_profiles`
--

CREATE TABLE `village_profiles` (
  `id` int(10) UNSIGNED NOT NULL,
  `section_key` varchar(60) NOT NULL,
  `title` varchar(200) NOT NULL,
  `content` mediumtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `village_profiles`
--

INSERT INTO `village_profiles` (`id`, `section_key`, `title`, `content`, `image`, `sort_order`, `updated_by`, `created_at`, `updated_at`) VALUES
(1, 'sejarah', 'Sejarah Desa', '<p>Tuliskan informasi sejarah desa Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 1, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(2, 'visi', 'Visi', '<p>Tuliskan informasi visi Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 2, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(3, 'misi', 'Misi', '<p>Tuliskan informasi misi Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 3, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(4, 'wilayah_administratif', 'Wilayah Administratif', '<p>Tuliskan informasi wilayah administratif Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 4, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(5, 'batas_wilayah', 'Batas Wilayah', '<p>Tuliskan informasi batas wilayah Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 5, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(6, 'demografi', 'Demografi Umum', '<p>Tuliskan informasi demografi umum Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 6, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(7, 'sarana_prasarana', 'Sarana dan Prasarana', '<p>Tuliskan informasi sarana dan prasarana Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 7, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(8, 'lembaga_desa', 'Lembaga Desa', '<p>Tuliskan informasi lembaga desa Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 8, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(9, 'geografis', 'Kondisi Geografis', '<p>Tuliskan informasi kondisi geografis Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 9, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35'),
(10, 'sosial_ekonomi', 'Kondisi Sosial Ekonomi', '<p>Tuliskan informasi kondisi sosial ekonomi Desa Sambi di sini. (Teks contoh — ubah melalui menu Profil Desa.)</p>', NULL, 10, NULL, '2026-11-28 04:00:35', '2026-11-28 04:00:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visitor_devices`
--

CREATE TABLE `visitor_devices` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` char(64) NOT NULL,
  `token_hint` char(12) NOT NULL,
  `session_key` char(64) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `device` varchar(20) DEFAULT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(30) DEFAULT NULL,
  `current_path` varchar(190) DEFAULT NULL,
  `current_title` varchar(190) DEFAULT NULL,
  `room_id` char(36) DEFAULT NULL,
  `pending_invite` tinyint(1) NOT NULL DEFAULT 0,
  `first_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `last_seen_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `visitor_devices`
--

INSERT INTO `visitor_devices` (`id`, `token_hash`, `token_hint`, `session_key`, `ip_address`, `user_agent`, `device`, `browser`, `os`, `current_path`, `current_title`, `room_id`, `pending_invite`, `first_seen_at`, `last_seen_at`, `updated_at`) VALUES
(1, 'df38729b7b54703a15d29a9220ccf95dec36c42e7d4d829a44ccae5712d6bacd', 'df38729b7b54', '645e052240d92f6ba36f0e8b4af16c520883abb5e15ee2e04c5219812e3d1285', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 04:02:08', '2026-11-28 04:04:08', '2026-11-28 04:04:08'),
(4, '0132c5938c6873dabba39cd2a4192a26ebc4a276c467ba5728109ea0c14fde97', '0132c5938c68', '253c9b3fd9a380d54d01d399e63d68ccf096832dbe16cf7562d594d9cf2656dc', '169.197.142.208', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'desktop', 'Chrome', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', '0a03311e-3e82-a9d3820f0d9a', 0, '2026-11-28 04:40:57', '2026-11-30 11:56:21', '2026-11-30 11:56:21'),
(67, '040d5c7d0ae0d2146a1ea40caaecdae6fdda23098625a016ff39c38b41c06947', '040d5c7d0ae0', '93f1f3d45d28efd200743d02dddc875048e709d99f28c72aec8e4022d564aa92', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 12:45:04', '2026-11-28 12:45:04', '2026-11-28 12:45:04'),
(71, 'a04ecc03148cef79f1850acdd3fbdfcb5ce95c8792ef6256deb7d9d770c2eeb0', 'a04ecc03148c', 'f5857827abb196f5cdc385a326fbf202aa797f398058a1bfef814fe2b3815bf5', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'hp', 'Safari', 'iOS', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 15:57:36', '2026-11-30 14:02:53', '2026-11-30 14:02:53'),
(73, 'b5063c62e83eb119cc3334d3fd682c3bf3337ee156ea804f979db4b2d653d7b6', 'b5063c62e83e', '26447ac7ce989fc52128569d9796258cefac6610cd0d24eeb0961ec5a2c814c3', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'hp', 'Safari', 'iOS', '/?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAcGRvZgJmZGlkFlExqvHD_YbHQO6j8MRnolg2zFKG_GNzcnRjBmFwcF9pZA8xMjQwMjQ1NzQyODc0MTQAAacUGF0pg9_FS6l_wioyMRkOKgb', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 17:10:02', '2026-11-28 17:15:28', '2026-11-28 17:15:28'),
(82, 'c3e1821a76f0a0675044b925fedba5da79a82bd9bed6c8002e32918ad011596b', 'c3e1821a76f0', 'd0e825943e947ca96c8b64102ee9b18517edef679960a2e57c8c547740049507', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 17:18:19', '2026-11-28 17:36:36', '2026-11-28 17:36:36'),
(85, 'a64d2f8b09e50240c016dddc942e5cd50a706cacdda39d5bec46630f9429af1d', 'a64d2f8b09e5', 'cf814ca7a52326fe04fa9894d67d7ab044e7f687fa09d2abb23a2f6ac85eb8e2', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'hp', 'Safari', 'iOS', '/?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAcGRvZgJmZGlkFlEx_iW3VeSU6PEFX4SN971AT0dpZwdzcnRjBmFwcF9pZA8xMjQwMjQ1NzQyODc0MTQAAac7xyOT7QreOHuRqygF6RaaRgR', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 18:01:55', '2026-11-28 18:02:37', '2026-11-28 18:02:37'),
(89, '7a3da35fcc5969af532817b9976ad25d081dccfe372e11050017c63ef0e4bc88', '7a3da35fcc59', 'fcabc9a0b2e730330892844cc8222eafc79ab78627bf884f23ceaaab064372d3', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'hp', 'Safari', 'iOS', '/?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAcGRvZgJmZGlkFlEzJf7dgmZn0kPYvcnd1eDfmI2ng6pzcnRjBmFwcF9pZA8xMjQwMjQ1NzQyODc0MTQAAaddMB9SchiijNpJovDWTQOyfid', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-28 21:11:44', '2026-11-30 10:06:03', '2026-11-30 10:06:03'),
(109, 'b62c5bcc2283f546d2d195632da8d45b1d90aec39e7139faf0f0fbf11f5c53ac', 'b62c5bcc2283', 'b82938b9ab68bfa957df0a2edef690d5fece407704a966bdc2e431f419c25413', '82.158.129.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1', 'hp', 'Safari', 'iOS', '/layanan/cek?tiket=LYN-261128-5DD7D', 'Cek Status Layanan - Desa Sambi', NULL, 0, '2026-11-28 22:20:27', '2026-11-28 22:21:53', '2026-11-28 22:21:53'),
(125, '2237f6d8c6fbade9b416d8c08843306023c79f4957848ec5e3f1c498647a949e', '2237f6d8c6fb', '79417d7fafc93c7736c49e494fdf08b58f868111d21c0e1a1170c5e684043601', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'hp', 'Safari', 'iOS', '/layanan/cek?tiket=LYN-261129-496A9', 'Cek Status Layanan - Desa Sambi', NULL, 0, '2026-11-29 02:32:04', '2026-11-29 02:36:34', '2026-11-29 02:36:34'),
(173, '383b46dd336395d8e2f14082bced1d58eb29735c70b3ecf769ba74a03315063d', '383b46dd3363', 'b75f3df835341852989e7d75b6bd4f250bc5cb4e68dc263d9ad189183e465212', '5.104.80.118', 'Mozilla/5.0 (Linux; Android 7.0; Moto G (4)) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/94.0.4590.2 Mobile Safari/537.36 Chrome-Lighthouse', 'hp', 'Chrome', 'Android', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-29 19:03:01', '2026-11-29 19:03:01', '2026-11-29 19:03:01'),
(175, 'd184286bc7112c914187bef81b771ea46b44927a1a2362acaeec32d6ef5a09c7', 'd184286bc711', '23e00984cebb8a80252f0c7b81e0749df271c90bf61bffd56b424999ea02625c', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'desktop', 'Chrome', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-30 03:08:20', '2026-11-30 03:08:20', '2026-11-30 03:08:20'),
(195, '692037e768cad22be8f9cfe8cbc14e83bf160451d02199056c9fa06ef4b01e19', '692037e768ca', 'dbabef3ad676de8c4e4344d3dc6a06e649e1f94bfbe8e7881e4eb111d853c440', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', '13075881-f6f4-993c92beec64', 0, '2026-11-30 11:29:05', '2026-11-30 11:29:09', '2026-11-30 11:29:09'),
(225, '5b6ed036fce0460e3d1e9b6fb1660ff97aff7ed1b68748ddbeb9e21eb9314ce8', '5b6ed036fce0', '952e6762f88b9c9590755b0d12ddf2ddb587f8abaaa5eec6df2a5543e2ba9537', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'hp', 'Safari', 'iOS', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-30 11:47:53', '2026-11-30 11:48:40', '2026-11-30 11:48:40'),
(231, 'd7478936a64d707e41600af8d5e5e6582908ddefdde3495730add98b698f9876', 'd7478936a64d', 'bb7a5c95feaf59467abca85d86e6740b1cba51668f4e19268efa0cca17a81c86', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-30 11:49:15', '2026-11-30 11:51:35', '2026-11-30 11:51:35'),
(233, 'd74f6eff26037254c7050b1bb65ac44efcea03099585c8c45866e42b9afe8f5c', 'd74f6eff2603', '1a566b9f5cd5e22b7af0bc8fa696b2feb3820f9b2dffd46b641b7f087832984c', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/', 'Desa Sambi - Website Resmi Pemerintah Desa', NULL, 0, '2026-11-30 11:49:32', '2026-11-30 11:49:32', '2026-11-30 11:49:32'),
(234, 'ee6c42a24b34c455f51fd6bd70cca8e464c36998a17289ac59652c8dcf130885', 'ee6c42a24b34', 'a378b4d55f49d8c5b3ef15d6bba6f5c6c64ab426ec89275223f9721684f8760a', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'desktop', 'Edge', 'Windows', '/profil', 'Profil Desa - Desa Sambi', NULL, 0, '2026-11-30 11:49:35', '2026-11-30 14:10:00', '2026-11-30 14:10:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `visit_logs`
--

CREATE TABLE `visit_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `path` varchar(190) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `referer` varchar(255) DEFAULT NULL,
  `device` varchar(20) DEFAULT NULL,
  `browser` varchar(30) DEFAULT NULL,
  `os` varchar(30) DEFAULT NULL,
  `language` varchar(12) DEFAULT NULL,
  `is_unique` tinyint(1) NOT NULL DEFAULT 0,
  `country` varchar(80) DEFAULT NULL,
  `region_name` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `visited_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `visit_logs`
--

INSERT INTO `visit_logs` (`id`, `path`, `ip_address`, `user_agent`, `referer`, `device`, `browser`, `os`, `language`, `is_unique`, `country`, `region_name`, `city`, `visited_at`) VALUES
(1, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 04:00:59'),
(2, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 04:03:20'),
(3, '/', '43.133.253.253', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-28 04:04:32'),
(4, '/', '103.172.70.33', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 04:06:46'),
(5, '/', '103.172.70.33', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 04:07:14'),
(6, '/', '43.165.67.31', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 04:13:03'),
(7, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 04:40:02'),
(8, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 12:13:18'),
(9, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 12:14:28'),
(10, '/', '43.133.91.48', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-28 12:17:57'),
(11, '/transparansi', '49.51.52.250', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 12:23:34'),
(12, '/kontak', '43.159.128.155', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 12:31:05'),
(13, '/agenda', '162.62.132.25', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 12:38:49'),
(14, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 12:44:59'),
(15, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 12:45:16'),
(16, '/', '104.253.228.98', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'United States', 'New York', 'New York City', '2026-11-28 12:56:07'),
(17, '/', '142.147.225.39', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'United States', 'Texas', 'Dallas', '2026-11-28 13:11:06'),
(18, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 13:14:24'),
(19, '/layanan/surat-keterangan-pindah', '43.134.56.214', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-28 13:21:10'),
(20, '/pengumuman', '43.166.244.66', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 13:31:14'),
(21, '/profil', '49.51.204.74', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 13:40:09'),
(22, '/', '13.221.3.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7_8 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', NULL, 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 13:54:30'),
(23, '/', '13.221.3.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7_8 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.0 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', NULL, 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 13:55:31'),
(24, '/', '216.38.230.115', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'en-US', 1, 'United States', 'Illinois', 'Chicago', '2026-11-28 14:00:25'),
(25, '/', '142.147.225.221', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'United States', 'Texas', 'Dallas', '2026-11-28 14:05:30'),
(26, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 15:50:09'),
(27, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 15:51:10'),
(28, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 15:51:28'),
(29, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 15:57:09'),
(30, '/', '43.157.50.58', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 16:12:16'),
(31, '/idm', '43.164.3.23', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Thailand', 'Bangkok', 'Bangkok', '2026-11-28 16:14:35'),
(32, '/layanan/surat-keterangan-usaha', '43.157.150.69', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-28 16:23:55'),
(33, '/sdgs', '43.131.45.213', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 16:45:40'),
(34, '/layanan/surat-pengantar-kk', '43.166.242.189', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 16:55:35'),
(35, '/', '43.159.140.236', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 17:03:14'),
(36, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'http://sambi.my.id/?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAcGRvZgJmZGlkFlExqvHD_YbHQO6j8MRnolg2zFKG_GNzcnRjBmFwcF9pZA8xMjQwMjQ1NzQyODc0MTQAAacUGF0pg9_FS6l_wioyMRkOKgb4I4qMcdL-vHZQPBrmAfyQL1Ce5UhqPcsbWQ_aem_Lp2vXrT', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 17:09:53'),
(37, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 17:10:29'),
(38, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 17:12:34'),
(39, '/', '170.106.107.87', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 17:13:18'),
(40, '/umkm', '43.157.38.131', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 17:25:42'),
(41, '/', '185.210.204.38', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'France', 'Île-de-France', 'Paris', '2026-11-28 17:33:15'),
(42, '/layanan/cek', '162.62.231.139', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 17:35:41'),
(43, '/berita/selamat-datang-di-website-resmi-desa-sambi', '57.141.2.33', 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Mobile Safari/537.36', 'http://m.facebook.com', 'hp', 'Chrome', 'Android', 'en-US', 1, 'United States', 'California', 'San Jose', '2026-11-28 17:37:50'),
(44, '/berita/selamat-datang-di-website-resmi-desa-sambi', '32.189.233.141', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36', 'https://www.facebook.com/', 'desktop', 'Chrome', 'Windows', 'en-US', 1, 'United States', 'Oregon', 'Boardman', '2026-11-28 17:37:58'),
(45, '/', '43.164.194.198', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-28 17:45:33'),
(46, '/layanan', '43.134.94.96', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-28 17:55:07'),
(47, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 18:01:53'),
(48, '/', '115.178.237.238', 'Mozilla/5.0 (iPad; CPU OS 27_2_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/24B156 Instagram 457.0.0.34.70 (iPad15,7; iPadOS 27_2_1; id_ID; id; scale=2.00; 1640x2360; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'tablet', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Yogyakarta', 'Gunung Kidul Regency', '2026-11-28 18:02:07'),
(49, '/layanan/surat-keterangan-domisili', '43.166.136.202', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 18:04:16'),
(50, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 18:12:34'),
(51, '/pemerintahan', '43.164.197.117', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-28 18:44:41'),
(52, '/dokumen', '49.51.252.146', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 18:53:37'),
(53, '/', '43.134.91.35', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-28 19:02:33'),
(54, '/idm', '43.167.232.38', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 19:05:45'),
(55, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 19:12:28'),
(56, '/hiburan', '43.164.133.138', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-28 19:35:11'),
(57, '/stunting', '43.153.123.3', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 19:43:48'),
(58, '/bansos', '49.51.183.220', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 19:54:48'),
(59, '/', '43.156.228.27', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-28 20:02:33'),
(60, '/', '170.106.179.68', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 20:10:20'),
(61, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 20:12:36'),
(62, '/hiburan', '43.165.174.53', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 20:13:13'),
(63, '/hiburan', '49.51.132.100', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 20:35:02'),
(64, '/statistik', '43.130.141.193', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 20:55:30'),
(65, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'http://sambi.my.id/?utm_source=ig&utm_medium=social&utm_content=link_in_bio&fbclid=PAZXh0bgNhZW0CMTEAcGRvZgJmZGlkFlExQhAhVdavjOTnupYTqEtuRkeoEwZzcnRjBmFwcF9pZA8xMjQwMjQ1NzQyODc0MTQAAadU48Pytkq3YwZsN3aUX6GZ3v-m4BJJyHgQTjbJnS4uxHPATlmuWU4SGiKWdw_aem_gpS9soO', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 21:11:42'),
(66, '/', '134.209.93.20', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'The Netherlands', 'North Holland', 'Amsterdam', '2026-11-28 21:12:58'),
(67, '/', '134.209.93.20', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'The Netherlands', 'North Holland', 'Amsterdam', '2026-11-28 21:13:00'),
(68, '/hiburan', '43.153.96.233', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 21:13:16'),
(69, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 21:14:22'),
(70, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 21:39:33'),
(71, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 22:00:13'),
(72, '/', '43.132.214.228', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Hong Kong', 'Kowloon', 'Hong Kong', '2026-11-28 22:04:13'),
(73, '/stunting', '43.153.54.138', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 22:09:48'),
(74, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 22:12:36'),
(75, '/', '170.106.11.141', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 22:16:46'),
(76, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 22:19:40'),
(77, '/', '82.158.129.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'West Java', 'Depok', '2026-11-28 22:20:19'),
(78, '/layanan', '82.158.129.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'West Java', 'Depok', '2026-11-28 22:20:41'),
(79, '/layanan/surat-keterangan-pindah', '82.158.129.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/layanan', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'West Java', 'Depok', '2026-11-28 22:20:50'),
(80, '/layanan/cek', '82.158.129.2', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.2 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/sw.js?v=20260727-entertainment-local-white', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'West Java', 'Depok', '2026-11-28 22:21:51'),
(81, '/', '43.166.224.244', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 22:38:32'),
(82, '/', '82.158.129.2', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko)', NULL, 'desktop', 'Lainnya', 'macOS', 'id-ID', 1, 'Indonesia', 'West Java', 'Depok', '2026-11-28 22:45:25'),
(83, '/kontak', '43.130.67.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-28 22:47:10'),
(84, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'https://sambi.my.id/', 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-28 22:50:30'),
(85, '/sdgs', '43.153.104.196', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 22:54:52'),
(86, '/layanan/surat-keterangan-kelahiran', '43.131.36.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-28 23:07:03'),
(87, '/', '47.89.129.126', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Henrico', '2026-11-28 23:09:37'),
(88, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 23:12:28'),
(89, '/layanan/surat-keterangan-kematian', '124.156.226.179', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-28 23:38:31'),
(90, '/galeri', '43.165.198.224', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Indonesia', 'Jakarta', 'Jakarta', '2026-11-28 23:47:58'),
(91, '/sotk', '43.153.19.83', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-28 23:57:54'),
(92, '/pengaduan', '43.131.45.213', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 00:08:37'),
(93, '/', '155.133.7.191', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 00:12:35'),
(94, '/layanan', '43.134.78.217', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'http://www.sambi.my.id/layanan/kirim', 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-29 00:18:24'),
(95, '/agenda', '43.131.23.154', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 00:38:31'),
(96, '/', '212.70.19.95', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'Australia', 'Victoria', 'Melbourne', '2026-11-29 00:43:05'),
(97, '/', '213.255.242.191', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'Germany', 'State of Berlin', 'Berlin', '2026-11-29 00:43:24'),
(98, '/', '89.46.153.118', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'Germany', 'State of Berlin', 'Berlin', '2026-11-29 00:43:26'),
(99, '/', '188.190.120.169', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'United Kingdom', 'England', 'City of London', '2026-11-29 00:43:33'),
(100, '/', '45.84.231.50', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'Austria', 'Vienna', 'Vienna', '2026-11-29 00:44:09'),
(101, '/', '45.84.228.139', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/156.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'Austria', 'Vienna', 'Vienna', '2026-11-29 00:44:35'),
(102, '/transparansi', '43.135.142.7', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 00:48:28'),
(103, '/profil', '43.159.152.184', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 00:58:13'),
(104, '/layanan/surat-keterangan-kehilangan', '43.153.35.128', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 01:18:01'),
(105, '/', '43.130.110.130', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 01:29:33'),
(106, '/', '18.209.240.186', 'Mozilla/5.0 (compatible; SiteAudit/1.0)', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 01:29:34'),
(107, '/', '18.209.240.186', 'Mozilla/5.0 (compatible; SiteAudit/1.0)', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 0, 'United States', 'Virginia', 'Ashburn', '2026-11-29 01:29:35'),
(108, '/', '18.209.240.186', 'Mozilla/5.0 (compatible; SiteAudit/1.0)', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 0, 'United States', 'Virginia', 'Ashburn', '2026-11-29 01:30:02'),
(109, '/', '159.65.144.112', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, 'India', 'Karnataka', 'Bengaluru', '2026-11-29 01:31:03'),
(110, '/pemerintahan', '43.167.157.80', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 01:39:32'),
(111, '/dokumen', '43.166.136.24', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 02:06:54'),
(112, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 02:12:33'),
(113, '/layanan/cek', '103.52.212.50', 'node', NULL, 'desktop', 'Lainnya', 'Lainnya', '*', 1, 'Indonesia', 'West Java', 'Cirebon', '2026-11-29 02:31:33'),
(114, '/layanan/cek', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 02:31:51'),
(115, '/', '47.236.65.119', 'Go-http-client/1.1', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 1, 'Singapore', 'North West', 'Singapore', '2026-11-29 02:34:37'),
(116, '/', '47.236.65.119', 'Go-http-client/1.1', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 1, 'Singapore', 'North West', 'Singapore', '2026-11-29 02:34:42'),
(117, '/statistik', '150.109.119.38', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Hong Kong', 'Kowloon', 'Hong Kong', '2026-11-29 02:41:26'),
(118, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 02:42:06'),
(119, '/pengaduan', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 02:42:09'),
(120, '/umkm', '49.51.73.183', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 02:45:12'),
(121, '/', '183.88.4.246', 'axios/1.17.0', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 1, 'Thailand', 'Bangkok', 'Bangkok', '2026-11-29 02:51:40'),
(122, '/', '34.219.227.65', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:109.0) Gecko/20100101 Firefox/109.0', NULL, 'desktop', 'Firefox', 'Windows', 'en-US', 1, 'United States', 'Oregon', 'Boardman', '2026-11-29 02:52:01'),
(123, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 02:52:54'),
(124, '/', '43.153.54.14', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 03:08:38'),
(125, '/hiburan', '43.157.191.20', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 03:10:22'),
(126, '/', '155.133.7.191', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 03:12:29'),
(127, '/layanan/cek', '43.134.56.214', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Singapore', 'North West', 'Singapore', '2026-11-29 03:19:33'),
(128, '/', '43.135.145.117', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 03:21:04'),
(129, '/berita', '43.131.36.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 03:30:54'),
(130, '/berita/selamat-datang-di-website-resmi-desa-sambi', '43.153.104.196', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 03:47:07'),
(131, '/layanan/surat-keterangan-usaha', '170.106.187.106', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 03:57:46'),
(132, '/', '43.135.144.81', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 04:00:13'),
(133, '/', '43.132.214.228', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Hong Kong', 'Kowloon', 'Hong Kong', '2026-11-29 04:03:34'),
(134, '/layanan', '43.165.126.130', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 04:07:16'),
(135, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 04:12:33'),
(136, '/', '43.157.188.74', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 04:37:48'),
(137, '/bansos', '43.164.197.117', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 04:47:31'),
(138, '/layanan', '43.166.131.228', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'http://sambi.my.id/layanan/kirim', 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 04:58:24'),
(139, '/layanan/surat-pengantar-nikah', '43.157.181.189', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 05:06:43'),
(140, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 05:14:22'),
(141, '/', '43.165.186.188', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 05:14:46'),
(142, '/layanan/surat-pengantar-kk', '43.157.180.116', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 05:16:57'),
(143, '/layanan/surat-keterangan-tidak-mampu', '43.153.62.161', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 05:41:01'),
(144, '/layanan/surat-keterangan-ahli-waris', '43.157.38.131', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 05:59:05'),
(145, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 06:14:27'),
(146, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 07:12:46'),
(147, '/', '49.51.72.236', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 08:06:31'),
(148, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 08:14:20'),
(149, '/', '43.157.175.122', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Brazil', 'São Paulo', 'São Paulo', '2026-11-29 08:17:37'),
(150, '/layanan/surat-pengantar-ktp', '170.106.35.137', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 08:24:27'),
(151, '/', '43.155.157.239', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-29 08:29:51'),
(152, '/layanan/surat-keterangan-pindah', '162.62.231.139', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 08:41:56'),
(153, '/', '159.253.216.218', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64; rv:123.0) Gecko/20100101 Firefox/123', NULL, 'desktop', 'Firefox', 'Windows', 'en-US', 1, 'United States', 'District of Columbia', 'Washington', '2026-11-29 08:57:39'),
(154, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 09:14:29'),
(155, '/layanan/surat-keterangan-kematian', '43.130.139.136', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'Virginia', 'Ashburn', '2026-11-29 09:22:00'),
(156, '/', '206.189.193.232', 'Mozilla/5.0 (X11; Linux x86_64; rv:153.0) Gecko/20100101 Firefox/153.0', NULL, 'desktop', 'Firefox', 'Linux', 'en-US', 1, NULL, NULL, NULL, '2026-11-29 09:23:08'),
(157, '/', '206.189.193.232', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, NULL, NULL, NULL, '2026-11-29 09:23:12'),
(158, '/', '43.134.100.175', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 10:03:00'),
(159, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 10:12:34'),
(160, '/', '43.155.188.157', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 10:13:26'),
(161, '/berita/selamat-datang-di-website-resmi-desa-sambi', '43.154.127.188', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 10:35:48'),
(162, '/layanan/surat-pengantar-ktp', '43.157.95.239', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 10:46:21'),
(163, '/layanan/surat-keterangan-kelahiran', '49.51.166.228', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 10:55:32'),
(164, '/', '43.135.145.77', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 11:09:21'),
(165, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 11:14:24'),
(166, '/berita', '43.130.116.87', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', 'http://www.sambi.my.id/berita/komentar', 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 11:26:14'),
(167, '/berita', '43.153.71.132', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 11:43:23'),
(168, '/berita', '43.130.116.87', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 11:56:25'),
(169, '/', '43.130.102.7', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 12:06:02'),
(170, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 12:12:24'),
(171, '/', '162.62.213.165', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 12:16:40'),
(172, '/berita', '49.51.36.179', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 12:19:42'),
(173, '/', '170.106.187.106', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-29 12:35:10'),
(174, '/layanan/surat-keterangan-tidak-mampu', '43.163.206.70', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 12:45:44'),
(175, '/', '43.153.10.83', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 12:50:54'),
(176, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 13:14:14'),
(177, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 14:12:33'),
(178, '/', '34.27.117.212', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/59.0.3071.104 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', NULL, 1, NULL, NULL, NULL, '2026-11-29 14:13:07'),
(179, '/', '34.27.117.212', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/59.0.3071.104 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', NULL, 1, NULL, NULL, NULL, '2026-11-29 14:13:08'),
(180, '/', '34.27.117.212', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5X Build/MDB08L) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/53.0.2785.124 Mobile Safari/537.36', NULL, 'hp', 'Chrome', 'Android', NULL, 1, NULL, NULL, NULL, '2026-11-29 14:13:14'),
(181, '/', '43.131.36.84', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Germany', 'Hesse', 'Frankfurt am Main', '2026-11-29 15:06:37'),
(182, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 15:14:09'),
(183, '/', '43.135.182.43', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 15:17:58');
INSERT INTO `visit_logs` (`id`, `path`, `ip_address`, `user_agent`, `referer`, `device`, `browser`, `os`, `language`, `is_unique`, `country`, `region_name`, `city`, `visited_at`) VALUES
(184, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 15:48:31'),
(185, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 16:12:26'),
(186, '/', '43.130.14.245', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 17:00:42'),
(187, '/', '43.153.119.119', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 17:11:47'),
(188, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 17:14:05'),
(189, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-29 18:11:58'),
(190, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 18:12:37'),
(191, '/', '43.132.214.228', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Hong Kong', 'Kowloon', 'Hong Kong', '2026-11-29 18:19:43'),
(192, '/', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:00:26'),
(193, '/', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:00:56'),
(194, '/', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:01:29'),
(195, '/', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:01:59'),
(196, '/', '5.104.80.118', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/91.0.4469.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, NULL, NULL, NULL, '2026-11-29 19:03:10'),
(197, '/layanan/cek', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:22'),
(198, '/berita/selamat-datang-di-website-resmi-desa-sambi', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:23'),
(199, '/layanan/surat-keterangan-pindah', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:23'),
(200, '/layanan/surat-keterangan-kematian', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(201, '/layanan/surat-keterangan-tidak-mampu', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(202, '/layanan/surat-keterangan-kelahiran', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(203, '/layanan/surat-pengantar-kk', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(204, '/layanan/surat-pengantar-ktp', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(205, '/layanan/surat-keterangan-usaha', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(206, '/layanan/surat-keterangan-domisili', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(207, '/pengumuman/1', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:24'),
(208, '/kontak', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(209, '/hiburan', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(210, '/pengaduan', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(211, '/stunting', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(212, '/transparansi', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(213, '/idm', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(214, '/bansos', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(215, '/sdgs', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:25'),
(216, '/statistik', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(217, '/dokumen', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(218, '/umkm', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(219, '/agenda', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(220, '/galeri', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(221, '/pengumuman', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(222, '/pemerintahan', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(223, '/berita', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(224, '/sotk', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(225, '/profil', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(226, '/layanan', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(227, '/', '5.104.80.118', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-29 19:03:26'),
(228, '/', '43.161.251.162', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 19:04:24'),
(229, '/', '84.247.154.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 19:14:19'),
(230, '/', '43.167.232.38', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 19:30:37'),
(231, '/', '114.10.151.189', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, NULL, NULL, NULL, '2026-11-29 19:44:32'),
(232, '/', '43.167.232.38', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 20:03:32'),
(233, '/', '155.133.7.191', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 20:14:27'),
(234, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 21:12:37'),
(235, '/', '43.133.253.253', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-29 22:03:35'),
(236, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 22:12:46'),
(237, '/', '43.130.174.37', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-29 22:13:56'),
(238, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-29 23:14:34'),
(239, '/', '101.42.46.71', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 00:04:47'),
(240, '/', '40.160.16.209', 'Mozilla/5.0 (X11; Linux x86_64; rv:160.0) Gecko/20100101 Firefox/160.0', NULL, 'desktop', 'Firefox', 'Linux', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 00:08:58'),
(241, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 00:14:29'),
(242, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 01:12:41'),
(243, '/', '60.191.125.34', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', NULL, 1, NULL, NULL, NULL, '2026-11-30 01:19:45'),
(244, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 01:56:14'),
(245, '/', '82.24.215.244', 'Mozilla/5.0 (compatible)', NULL, 'desktop', 'Lainnya', 'Lainnya', NULL, 1, NULL, NULL, NULL, '2026-11-30 02:07:07'),
(246, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 02:12:31'),
(247, '/', '43.165.197.116', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 02:16:44'),
(248, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:00:00'),
(249, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:00:53'),
(250, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:00:53'),
(251, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:02:54'),
(252, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:02:54'),
(253, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:02:54'),
(254, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:06:58'),
(255, '/', '43.164.190.28', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 03:10:10'),
(256, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 03:25:30'),
(257, '/', '49.51.73.183', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'United States', 'California', 'Santa Clara', '2026-11-30 03:26:40'),
(258, '/', '43.130.9.111', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 04:05:53'),
(259, '/', '5.104.81.235', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 04:14:26'),
(260, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 05:14:26'),
(261, '/', '5.104.81.235', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 06:12:34'),
(262, '/', '5.104.85.58', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 07:12:28'),
(263, '/', '155.133.7.207', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-30 07:42:52'),
(264, '/', '155.133.7.207', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-30 07:43:22'),
(265, '/', '103.23.200.50', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 08:00:52'),
(266, '/', '192.144.133.168', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 08:05:05'),
(267, '/', '43.130.102.223', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 08:08:10'),
(268, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 08:14:29'),
(269, '/', '43.130.139.177', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 08:21:56'),
(270, '/', '18.216.31.98', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/114.0.0.0 Safari/537.36 Edg/114.0.1823.51', NULL, 'desktop', 'Edge', 'Windows', NULL, 1, NULL, NULL, NULL, '2026-11-30 08:54:55'),
(271, '/', '135.136.7.201', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/27.0 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'ar-AE', 1, NULL, NULL, NULL, '2026-11-30 08:54:58'),
(272, '/', '5.104.85.5', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 09:12:50'),
(273, '/', '34.87.83.48', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Linux', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 09:14:45'),
(274, '/', '194.127.199.45', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 09:59:49'),
(275, '/', '43.166.128.187', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 10:04:17'),
(276, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 26_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/23D127 Instagram 457.0.0.34.70 (iPhone14,5; iOS 26_3; id_ID; id; scale=3.00; 1170x2532; IABMV/1; 1120547232) Safari/604.1', 'https://l.instagram.com/', 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 10:05:56'),
(277, '/', '5.104.81.235', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 10:12:50'),
(278, '/', '43.130.31.17', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 10:14:07'),
(279, '/', '5.104.81.235', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 11:14:30'),
(280, '/', '43.133.253.253', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, 'South Korea', 'Seoul', 'Seoul', '2026-11-30 11:15:43'),
(281, '/', '38.128.66.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, NULL, NULL, NULL, '2026-11-30 11:19:22'),
(282, '/', '38.128.66.22', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 0, NULL, NULL, NULL, '2026-11-30 11:19:32'),
(283, '/', '155.133.7.207', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-30 11:20:53'),
(284, '/', '155.133.7.207', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', NULL, 1, NULL, NULL, NULL, '2026-11-30 11:21:24'),
(285, '/', '34.143.188.187', 'Mozilla/5.0 (Linux; Android 14; SM-S928B) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Mobile Safari/537.36', NULL, 'hp', 'Chrome', 'Android', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 11:27:07'),
(286, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:29:00'),
(287, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:47:43'),
(288, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:47:59'),
(289, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:48:06'),
(290, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:48:08'),
(291, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/sw.js?v=20260727-entertainment-local-white', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:48:30'),
(292, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/sw.js?v=20260727-entertainment-local-white', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:48:43'),
(293, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:48:53'),
(294, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:49:10'),
(295, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:49:32'),
(296, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 11:49:39'),
(297, '/', '43.165.125.66', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 12:07:05'),
(298, '/', '5.104.85.13', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 12:12:38'),
(299, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:09'),
(300, '/layanan', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:13'),
(301, '/layanan/surat-keterangan-belum-menikah', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/layanan', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:17'),
(302, '/layanan', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:28'),
(303, '/layanan/surat-keterangan-kematian', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/layanan', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:33'),
(304, '/layanan', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:40'),
(305, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', 'https://sambi.my.id/layanan', 'hp', 'Safari', 'iOS', 'id-ID', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 12:14:48'),
(306, '/', '43.159.34.167', 'Mozilla/5.0 (iPhone; CPU iPhone OS 13_2_3 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/13.0.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'zh-CN', 1, NULL, NULL, NULL, '2026-11-30 12:17:46'),
(307, '/', '142.147.225.163', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 12:58:50'),
(308, '/layanan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:39:32'),
(309, '/berita', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/layanan', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:39:39'),
(310, '/sotk', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/berita', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:39:49'),
(311, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:50:36'),
(312, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', NULL, 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:51:54'),
(313, '/layanan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:53:12'),
(314, '/berita', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/layanan', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:53:16'),
(315, '/profil', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/berita', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:53:21'),
(316, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/profil', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 13:53:30'),
(317, '/', '103.172.70.33', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_7 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/26.3 Mobile/15E148 Safari/604.1', NULL, 'hp', 'Safari', 'iOS', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:01:48'),
(318, '/profil', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:07:08'),
(319, '/berita', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/profil', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:07:17'),
(320, '/layanan', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/berita', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:07:18'),
(321, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/layanan', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:07:27'),
(322, '/profil', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'https://sambi.my.id/', 'desktop', 'Edge', 'Windows', 'en-US', 0, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:07:32'),
(323, '/', '172.120.174.12', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 14:09:09'),
(324, '/', '82.108.15.30', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, NULL, NULL, NULL, '2026-11-30 14:11:33'),
(325, '/', '84.247.154.4', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/93.0.4577.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'macOS', 'en-US', 1, 'Japan', 'Tokyo', 'Tokyo', '2026-11-30 14:12:49'),
(326, '/', '103.172.70.33', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', NULL, 'desktop', 'Chrome', 'Windows', 'id-ID', 1, 'Indonesia', 'Central Java', 'Surakarta', '2026-11-30 14:35:22');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_logs_user` (`user_id`),
  ADD KEY `idx_logs_created` (`created_at`);

--
-- Indeks untuk tabel `admin_face_login_attempts`
--
ALTER TABLE `admin_face_login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_face_attempt_user_date` (`user_id`,`created_at`),
  ADD KEY `idx_face_attempt_success_date` (`success`,`created_at`);

--
-- Indeks untuk tabel `admin_face_profiles`
--
ALTER TABLE `admin_face_profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_face_user_active` (`user_id`,`is_active`),
  ADD KEY `fk_face_creator` (`created_by`);

--
-- Indeks untuk tabel `agendas`
--
ALTER TABLE `agendas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_agenda_date` (`event_date`),
  ADD KEY `idx_agenda_public_date` (`deleted_at`,`event_date`),
  ADD KEY `idx_agenda_public` (`event_date`,`status`,`deleted_at`);

--
-- Indeks untuk tabel `announcements`
--
ALTER TABLE `announcements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ann_active` (`is_active`,`start_date`,`end_date`),
  ADD KEY `idx_announcement_public` (`is_active`,`deleted_at`,`start_date`,`end_date`);

--
-- Indeks untuk tabel `background_music`
--
ALTER TABLE `background_music`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_music_active_schedule` (`is_active`,`start_date`,`end_date`),
  ADD KEY `idx_music_public` (`is_active`,`start_date`,`end_date`,`id`);

--
-- Indeks untuk tabel `bansos_programs`
--
ALTER TABLE `bansos_programs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tahun` (`tahun`),
  ADD KEY `idx_bansos_program_year` (`tahun`,`is_active`,`nama`);

--
-- Indeks untuk tabel `bansos_recipients`
--
ALTER TABLE `bansos_recipients`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_program` (`program_id`),
  ADD KEY `idx_bansos_recipient_program` (`program_id`,`nama`);

--
-- Indeks untuk tabel `blocked_ips`
--
ALTER TABLE `blocked_ips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_ip` (`ip`);

--
-- Indeks untuk tabel `budget_transparencies`
--
ALTER TABLE `budget_transparencies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_budget_year` (`year`,`type`);

--
-- Indeks untuk tabel `chat_admin_initiations`
--
ALTER TABLE `chat_admin_initiations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_chat_init_room` (`room_id`),
  ADD KEY `idx_chat_init_device` (`visitor_device_id`),
  ADD KEY `idx_chat_init_admin` (`admin_user_id`),
  ADD KEY `idx_chat_init_created` (`created_at`);

--
-- Indeks untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_room` (`room_id`,`id`),
  ADD KEY `idx_message_status` (`room_id`,`sender`,`read_at`);

--
-- Indeks untuk tabel `chat_quick_replies`
--
ALTER TABLE `chat_quick_replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_quick_active` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `chat_rooms`
--
ALTER TABLE `chat_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_last` (`last_message_at`),
  ADD KEY `idx_room_device` (`visitor_device_id`);

--
-- Indeks untuk tabel `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket` (`ticket`),
  ADD KEY `idx_comp_status` (`status`),
  ADD KEY `idx_complaint_ticket_deleted` (`ticket`,`deleted_at`),
  ADD KEY `idx_complaint_status_created` (`status`,`created_at`),
  ADD KEY `idx_complaint_category_created` (`category`,`created_at`),
  ADD KEY `idx_complaint_ticket` (`ticket`),
  ADD KEY `idx_complaint_status_date` (`status`,`created_at`,`deleted_at`),
  ADD KEY `idx_complaint_category` (`category`,`created_at`);

--
-- Indeks untuk tabel `complaint_responses`
--
ALTER TABLE `complaint_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cr_complaint` (`complaint_id`);

--
-- Indeks untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_date` (`created_at`);

--
-- Indeks untuk tabel `development_projects`
--
ALTER TABLE `development_projects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_proj_year` (`year`);

--
-- Indeks untuk tabel `documents`
--
ALTER TABLE `documents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_doc_cat` (`category`,`is_public`,`is_active`),
  ADD KEY `idx_documents_public_year` (`is_public`,`is_active`,`deleted_at`,`year`),
  ADD KEY `idx_documents_category` (`category`,`deleted_at`);

--
-- Indeks untuk tabel `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_emergency_order` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `entertainment_activity_rewards`
--
ALTER TABLE `entertainment_activity_rewards`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_activity_daily` (`device_id`,`reward_date`,`activity_key`),
  ADD KEY `idx_ent_activity_date` (`reward_date`,`activity_key`),
  ADD KEY `idx_ent_activity_device` (`device_id`,`created_at`);

--
-- Indeks untuk tabel `entertainment_daily_bonuses`
--
ALTER TABLE `entertainment_daily_bonuses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_daily_bonus` (`device_id`,`bonus_date`,`bonus_key`);

--
-- Indeks untuk tabel `entertainment_daily_boxes`
--
ALTER TABLE `entertainment_daily_boxes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_box_daily` (`device_id`,`claim_date`),
  ADD KEY `idx_ent_box_date` (`claim_date`);

--
-- Indeks untuk tabel `entertainment_daily_games`
--
ALTER TABLE `entertainment_daily_games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_daily_game` (`device_id`,`play_date`,`game_type`),
  ADD KEY `idx_ent_daily_date` (`play_date`,`game_type`);

--
-- Indeks untuk tabel `entertainment_devices`
--
ALTER TABLE `entertainment_devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_device_token` (`token_hash`),
  ADD KEY `idx_ent_points` (`total_points`),
  ADD KEY `idx_ent_last_seen` (`last_seen_at`),
  ADD KEY `idx_ent_ip` (`ip_address`);

--
-- Indeks untuk tabel `entertainment_device_badges`
--
ALTER TABLE `entertainment_device_badges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_device_badge` (`device_id`,`badge_key`),
  ADD KEY `idx_ent_badge_key` (`badge_key`);

--
-- Indeks untuk tabel `entertainment_device_ips`
--
ALTER TABLE `entertainment_device_ips`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_device_ip` (`device_id`,`ip_address`),
  ADD KEY `idx_ent_ip_address` (`ip_address`),
  ADD KEY `idx_ent_ip_last_seen` (`last_seen_at`);

--
-- Indeks untuk tabel `entertainment_events`
--
ALTER TABLE `entertainment_events`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ent_event_device` (`device_id`,`created_at`),
  ADD KEY `idx_ent_event_type` (`event_type`,`game_type`,`created_at`),
  ADD KEY `idx_ent_event_ip` (`ip_address`),
  ADD KEY `idx_ent_event_created` (`created_at`,`event_type`,`game_type`);

--
-- Indeks untuk tabel `entertainment_facts`
--
ALTER TABLE `entertainment_facts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ent_fact_active` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `entertainment_game_sessions`
--
ALTER TABLE `entertainment_game_sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_game_session_token` (`token_hash`),
  ADD UNIQUE KEY `uq_ent_game_nonce` (`nonce_hash`),
  ADD KEY `idx_ent_game_session_device` (`device_id`,`game_type`,`started_at`),
  ADD KEY `idx_ent_game_session_expiry` (`expires_at`,`used_at`),
  ADD KEY `idx_ent_game_device` (`device_id`,`game_type`,`started_at`),
  ADD KEY `idx_ent_game_expiry` (`expires_at`,`used_at`);

--
-- Indeks untuk tabel `entertainment_polls`
--
ALTER TABLE `entertainment_polls`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ent_poll_active` (`is_active`,`starts_at`,`ends_at`);

--
-- Indeks untuk tabel `entertainment_poll_options`
--
ALTER TABLE `entertainment_poll_options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ent_poll_option` (`poll_id`,`sort_order`);

--
-- Indeks untuk tabel `entertainment_poll_votes`
--
ALTER TABLE `entertainment_poll_votes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_poll_device` (`poll_id`,`device_id`),
  ADD KEY `idx_ent_poll_vote` (`poll_id`,`option_id`),
  ADD KEY `idx_ent_poll_vote_device` (`device_id`,`created_at`);

--
-- Indeks untuk tabel `entertainment_quiz_answers`
--
ALTER TABLE `entertainment_quiz_answers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_quiz_daily` (`device_id`,`answer_date`),
  ADD KEY `idx_ent_quiz_question` (`question_id`),
  ADD KEY `idx_ent_quiz_date` (`answer_date`);

--
-- Indeks untuk tabel `entertainment_quiz_assignments`
--
ALTER TABLE `entertainment_quiz_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_quiz_assignment` (`device_id`,`assignment_date`),
  ADD KEY `idx_ent_quiz_assignment_question` (`question_id`),
  ADD KEY `idx_ent_quiz_assignment_date` (`assignment_date`);

--
-- Indeks untuk tabel `entertainment_quiz_questions`
--
ALTER TABLE `entertainment_quiz_questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ent_quiz_active` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `entertainment_story_progress`
--
ALTER TABLE `entertainment_story_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_story_device` (`device_id`,`story_key`),
  ADD KEY `idx_ent_story_updated` (`updated_at`);

--
-- Indeks untuk tabel `entertainment_wheel_spins`
--
ALTER TABLE `entertainment_wheel_spins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_ent_wheel_daily` (`device_id`,`spin_date`),
  ADD KEY `idx_ent_wheel_date` (`spin_date`);

--
-- Indeks untuk tabel `event_effects`
--
ALTER TABLE `event_effects`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_event_active` (`is_active`,`start_date`,`end_date`);

--
-- Indeks untuk tabel `event_effect_logs`
--
ALTER TABLE `event_effect_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_eel_event` (`event_effect_id`);

--
-- Indeks untuk tabel `event_effect_schedules`
--
ALTER TABLE `event_effect_schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ees_event` (`event_effect_id`);

--
-- Indeks untuk tabel `families`
--
ALTER TABLE `families`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_families_kk` (`no_kk`),
  ADD KEY `idx_fam_wilayah` (`dusun_id`,`rw_id`,`rt_id`);

--
-- Indeks untuk tabel `family_members`
--
ALTER TABLE `family_members`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_family_members_resident` (`resident_id`),
  ADD KEY `idx_fm_family` (`family_id`),
  ADD KEY `idx_fm_resident` (`resident_id`);

--
-- Indeks untuk tabel `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_faqs_order` (`is_active`,`sort_order`);

--
-- Indeks untuk tabel `feedback_questions`
--
ALTER TABLE `feedback_questions`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `feedback_responses`
--
ALTER TABLE `feedback_responses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_created` (`created_at`),
  ADD KEY `idx_feedback_date` (`created_at`);

--
-- Indeks untuk tabel `galleries`
--
ALTER TABLE `galleries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_gal_album` (`album_id`,`is_active`),
  ADD KEY `idx_gallery_public` (`is_active`,`deleted_at`,`album_id`,`year`),
  ADD KEY `idx_gallery_category` (`category`,`deleted_at`);

--
-- Indeks untuk tabel `gallery_albums`
--
ALTER TABLE `gallery_albums`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_album_public` (`is_active`,`slug`);

--
-- Indeks untuk tabel `idm_data`
--
ALTER TABLE `idm_data`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uk_tahun` (`tahun`);

--
-- Indeks untuk tabel `import_logs`
--
ALTER TABLE `import_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `instagram_posts`
--
ALTER TABLE `instagram_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ig_news` (`news_id`),
  ADD KEY `idx_ig_status` (`status`);

--
-- Indeks untuk tabel `ip_locations`
--
ALTER TABLE `ip_locations`
  ADD PRIMARY KEY (`ip`);

--
-- Indeks untuk tabel `media_files`
--
ALTER TABLE `media_files`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_menus_loc` (`location`,`is_active`,`sort_order`),
  ADD KEY `idx_menu_render` (`location`,`is_active`,`parent_id`,`sort_order`),
  ADD KEY `idx_menu_location_active` (`location`,`is_active`,`sort_order`,`parent_id`);

--
-- Indeks untuk tabel `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_news_status` (`status`,`published_at`),
  ADD KEY `idx_news_cat` (`category_id`),
  ADD KEY `idx_news_views` (`views`),
  ADD KEY `idx_news_public` (`status`,`deleted_at`,`published_at`),
  ADD KEY `idx_news_category_public` (`category_id`,`status`,`deleted_at`,`published_at`),
  ADD KEY `idx_news_title` (`title`),
  ADD KEY `idx_news_title_search` (`title`(120));

--
-- Indeks untuk tabel `news_categories`
--
ALTER TABLE `news_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `news_comments`
--
ALTER TABLE `news_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_comments_news` (`news_id`,`is_approved`),
  ADD KEY `idx_news_comment_public` (`news_id`,`is_approved`,`created_at`);

--
-- Indeks untuk tabel `news_tags`
--
ALTER TABLE `news_tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `news_tag_relations`
--
ALTER TABLE `news_tag_relations`
  ADD PRIMARY KEY (`news_id`,`tag_id`);

--
-- Indeks untuk tabel `pages`
--
ALTER TABLE `pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `push_notifications`
--
ALTER TABLE `push_notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `push_subscriptions`
--
ALTER TABLE `push_subscriptions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_endpoint` (`endpoint_hash`),
  ADD KEY `idx_push_created` (`created_at`);

--
-- Indeks untuk tabel `regions`
--
ALTER TABLE `regions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_regions_type` (`type`),
  ADD KEY `idx_regions_parent` (`parent_id`);

--
-- Indeks untuk tabel `request_rate_limits`
--
ALTER TABLE `request_rate_limits`
  ADD PRIMARY KEY (`bucket_key`),
  ADD KEY `idx_rate_updated` (`updated_at`),
  ADD KEY `idx_rate_endpoint_ip` (`endpoint`,`ip_address`,`window_start`);

--
-- Indeks untuk tabel `residents`
--
ALTER TABLE `residents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_residents_nik` (`nik`),
  ADD KEY `idx_res_nama` (`nama`),
  ADD KEY `idx_res_kk` (`no_kk`),
  ADD KEY `idx_res_wilayah` (`dusun_id`,`rw_id`,`rt_id`),
  ADD KEY `idx_res_deleted` (`deleted_at`),
  ADD KEY `idx_res_jk` (`jenis_kelamin`),
  ADD KEY `idx_res_status` (`status_penduduk`),
  ADD KEY `idx_resident_public_status` (`status_penduduk`,`deleted_at`),
  ADD KEY `idx_resident_area` (`dusun_id`,`rw_id`,`rt_id`,`status_penduduk`,`deleted_at`);

--
-- Indeks untuk tabel `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indeks untuk tabel `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`);

--
-- Indeks untuk tabel `screenshot_attempts`
--
ALTER TABLE `screenshot_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_ip` (`ip_address`),
  ADD KEY `idx_created` (`created_at`);

--
-- Indeks untuk tabel `screenshot_chat_targets`
--
ALTER TABLE `screenshot_chat_targets`
  ADD PRIMARY KEY (`attempt_id`),
  ADD KEY `idx_ss_chat_session` (`session_key`,`invite_pending`),
  ADD KEY `idx_ss_chat_token` (`visitor_token`,`invite_pending`),
  ADD KEY `idx_ss_chat_ip` (`ip_address`),
  ADD KEY `idx_ss_chat_room` (`room_id`);

--
-- Indeks untuk tabel `sdgs_scores`
--
ALTER TABLE `sdgs_scores`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `security_rate_limits`
--
ALTER TABLE `security_rate_limits`
  ADD PRIMARY KEY (`bucket_hash`),
  ADD KEY `idx_security_rate_reset` (`reset_at`);

--
-- Indeks untuk tabel `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `idx_services_public` (`is_active`,`deleted_at`,`name`);

--
-- Indeks untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket` (`ticket`),
  ADD KEY `idx_sr_status` (`status`),
  ADD KEY `idx_sr_service` (`service_id`),
  ADD KEY `idx_service_ticket_deleted` (`ticket`,`deleted_at`),
  ADD KEY `idx_service_status_created` (`status`,`created_at`),
  ADD KEY `idx_service_service_created` (`service_id`,`created_at`),
  ADD KEY `idx_service_nik` (`nik`),
  ADD KEY `idx_service_ticket` (`ticket`),
  ADD KEY `idx_service_status_date` (`status`,`created_at`,`deleted_at`),
  ADD KEY `idx_letter_token` (`letter_token_hash`),
  ADD KEY `idx_verify_code` (`verify_code`);

--
-- Indeks untuk tabel `service_requirements`
--
ALTER TABLE `service_requirements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sreq_service` (`service_id`);

--
-- Indeks untuk tabel `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `sotk_items`
--
ALTER TABLE `sotk_items`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `stunting_data`
--
ALTER TABLE `stunting_data`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_rt_rw` (`rt`,`rw`),
  ADD KEY `idx_periksa` (`tanggal_pemeriksaan`),
  ADD KEY `idx_stunting_date_area` (`tanggal_pemeriksaan`,`rw`,`rt`),
  ADD KEY `idx_stunting_status_date` (`status`,`tanggal_pemeriksaan`);

--
-- Indeks untuk tabel `umkm_products`
--
ALTER TABLE `umkm_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_umkm_public_category` (`is_active`,`deleted_at`,`category`,`id`),
  ADD KEY `idx_umkm_public` (`is_active`,`deleted_at`,`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_users_role` (`role_id`);

--
-- Indeks untuk tabel `user_permissions`
--
ALTER TABLE `user_permissions`
  ADD PRIMARY KEY (`user_id`,`permission_id`),
  ADD KEY `idx_user_permissions_permission` (`permission_id`),
  ADD KEY `idx_user_permissions_effect` (`effect`);

--
-- Indeks untuk tabel `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`,`role_id`);

--
-- Indeks untuk tabel `village_officials`
--
ALTER TABLE `village_officials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_off_cat` (`kategori`,`is_active`,`sort_order`);

--
-- Indeks untuk tabel `village_potentials`
--
ALTER TABLE `village_potentials`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_potential_public_category` (`is_active`,`deleted_at`,`category`,`id`),
  ADD KEY `idx_potential_public` (`is_active`,`deleted_at`,`id`);

--
-- Indeks untuk tabel `village_profiles`
--
ALTER TABLE `village_profiles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `section_key` (`section_key`);

--
-- Indeks untuk tabel `visitor_devices`
--
ALTER TABLE `visitor_devices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_visitor_device_token` (`token_hash`),
  ADD KEY `idx_visitor_device_online` (`last_seen_at`),
  ADD KEY `idx_visitor_device_room` (`room_id`),
  ADD KEY `idx_visitor_device_ip` (`ip_address`);

--
-- Indeks untuk tabel `visit_logs`
--
ALTER TABLE `visit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_visited` (`visited_at`),
  ADD KEY `idx_path` (`path`),
  ADD KEY `idx_ip` (`ip_address`),
  ADD KEY `idx_visit_date_path` (`visited_at`,`path`),
  ADD KEY `idx_visit_unique_date` (`is_unique`,`visited_at`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT untuk tabel `admin_face_login_attempts`
--
ALTER TABLE `admin_face_login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `admin_face_profiles`
--
ALTER TABLE `admin_face_profiles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `agendas`
--
ALTER TABLE `agendas`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `announcements`
--
ALTER TABLE `announcements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `background_music`
--
ALTER TABLE `background_music`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bansos_programs`
--
ALTER TABLE `bansos_programs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `bansos_recipients`
--
ALTER TABLE `bansos_recipients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `blocked_ips`
--
ALTER TABLE `blocked_ips`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `budget_transparencies`
--
ALTER TABLE `budget_transparencies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_admin_initiations`
--
ALTER TABLE `chat_admin_initiations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `chat_messages`
--
ALTER TABLE `chat_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `chat_quick_replies`
--
ALTER TABLE `chat_quick_replies`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `complaint_responses`
--
ALTER TABLE `complaint_responses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `development_projects`
--
ALTER TABLE `development_projects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `documents`
--
ALTER TABLE `documents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `emergency_contacts`
--
ALTER TABLE `emergency_contacts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `entertainment_activity_rewards`
--
ALTER TABLE `entertainment_activity_rewards`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_daily_bonuses`
--
ALTER TABLE `entertainment_daily_bonuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_daily_boxes`
--
ALTER TABLE `entertainment_daily_boxes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_daily_games`
--
ALTER TABLE `entertainment_daily_games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_devices`
--
ALTER TABLE `entertainment_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_device_badges`
--
ALTER TABLE `entertainment_device_badges`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_device_ips`
--
ALTER TABLE `entertainment_device_ips`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_events`
--
ALTER TABLE `entertainment_events`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_facts`
--
ALTER TABLE `entertainment_facts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `entertainment_game_sessions`
--
ALTER TABLE `entertainment_game_sessions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_polls`
--
ALTER TABLE `entertainment_polls`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `entertainment_poll_options`
--
ALTER TABLE `entertainment_poll_options`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `entertainment_poll_votes`
--
ALTER TABLE `entertainment_poll_votes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_quiz_answers`
--
ALTER TABLE `entertainment_quiz_answers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_quiz_assignments`
--
ALTER TABLE `entertainment_quiz_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_quiz_questions`
--
ALTER TABLE `entertainment_quiz_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `entertainment_story_progress`
--
ALTER TABLE `entertainment_story_progress`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `entertainment_wheel_spins`
--
ALTER TABLE `entertainment_wheel_spins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `event_effects`
--
ALTER TABLE `event_effects`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `event_effect_logs`
--
ALTER TABLE `event_effect_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `event_effect_schedules`
--
ALTER TABLE `event_effect_schedules`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `families`
--
ALTER TABLE `families`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `family_members`
--
ALTER TABLE `family_members`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `feedback_questions`
--
ALTER TABLE `feedback_questions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `feedback_responses`
--
ALTER TABLE `feedback_responses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `galleries`
--
ALTER TABLE `galleries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `gallery_albums`
--
ALTER TABLE `gallery_albums`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `idm_data`
--
ALTER TABLE `idm_data`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `import_logs`
--
ALTER TABLE `import_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `instagram_posts`
--
ALTER TABLE `instagram_posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `media_files`
--
ALTER TABLE `media_files`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `menus`
--
ALTER TABLE `menus`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT untuk tabel `news`
--
ALTER TABLE `news`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `news_categories`
--
ALTER TABLE `news_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `news_comments`
--
ALTER TABLE `news_comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `news_tags`
--
ALTER TABLE `news_tags`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `pages`
--
ALTER TABLE `pages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1077;

--
-- AUTO_INCREMENT untuk tabel `push_notifications`
--
ALTER TABLE `push_notifications`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `push_subscriptions`
--
ALTER TABLE `push_subscriptions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT untuk tabel `regions`
--
ALTER TABLE `regions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `residents`
--
ALTER TABLE `residents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `screenshot_attempts`
--
ALTER TABLE `screenshot_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `sdgs_scores`
--
ALTER TABLE `sdgs_scores`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `services`
--
ALTER TABLE `services`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `service_requirements`
--
ALTER TABLE `service_requirements`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=338;

--
-- AUTO_INCREMENT untuk tabel `sotk_items`
--
ALTER TABLE `sotk_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `stunting_data`
--
ALTER TABLE `stunting_data`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `umkm_products`
--
ALTER TABLE `umkm_products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `village_officials`
--
ALTER TABLE `village_officials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `village_potentials`
--
ALTER TABLE `village_potentials`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `village_profiles`
--
ALTER TABLE `village_profiles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `visitor_devices`
--
ALTER TABLE `visitor_devices`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=476;

--
-- AUTO_INCREMENT untuk tabel `visit_logs`
--
ALTER TABLE `visit_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=327;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `admin_face_profiles`
--
ALTER TABLE `admin_face_profiles`
  ADD CONSTRAINT `fk_face_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_face_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `bansos_recipients`
--
ALTER TABLE `bansos_recipients`
  ADD CONSTRAINT `fk_recipient_program` FOREIGN KEY (`program_id`) REFERENCES `bansos_programs` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
