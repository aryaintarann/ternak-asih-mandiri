-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 31 Jan 2026 pada 09.28
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ayam_broiler`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `bibit`
--

CREATE TABLE `bibit` (
  `id_bibit` int(10) UNSIGNED NOT NULL,
  `id_kategori_bibit` int(11) NOT NULL,
  `nama_bibit` varchar(255) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `deskripsi_bibit` text NOT NULL,
  `gambar_bibit` varchar(255) NOT NULL,
  `biaya_bibit` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `bibit`
--

INSERT INTO `bibit` (`id_bibit`, `id_kategori_bibit`, `nama_bibit`, `supplier`, `deskripsi_bibit`, `gambar_bibit`, `biaya_bibit`, `created_at`, `updated_at`) VALUES
(1, 1, 'Bibit Ringan', 'Supplier 1A', '<p>Bibit Ringan</p>', 'Bibit Ayam20250425101517.jpg', 100000, '2025-04-25 02:15:17', '2025-04-25 02:15:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_kondisi_ayam`
--

CREATE TABLE `catatan_kondisi_ayam` (
  `id_catatan_kondisi` bigint(20) UNSIGNED NOT NULL,
  `id_kandang` bigint(20) UNSIGNED NOT NULL,
  `kesehatan` varchar(255) NOT NULL,
  `pertumbuhan` varchar(255) NOT NULL,
  `jumlah_kematian` int(11) NOT NULL DEFAULT 0,
  `waktu` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `catatan_kondisi_ayam`
--

INSERT INTO `catatan_kondisi_ayam` (`id_catatan_kondisi`, `id_kandang`, `kesehatan`, `pertumbuhan`, `jumlah_kematian`, `waktu`, `created_at`, `updated_at`) VALUES
(1, 2, 'Sehat', 'Lambat', 3, '2026-01-27', '2026-01-27 15:21:29', '2026-01-27 15:21:29');

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_pakan`
--

CREATE TABLE `catatan_pakan` (
  `id_catatan` bigint(20) UNSIGNED NOT NULL,
  `id_pakan` bigint(20) UNSIGNED NOT NULL,
  `jenis_pakan` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `catatan_pakan`
--

INSERT INTO `catatan_pakan` (`id_catatan`, `id_pakan`, `jenis_pakan`, `jumlah`, `waktu`, `created_at`, `updated_at`) VALUES
(4, 4, 'Ubi', 5, '2026-01-26 16:00:00', '2026-01-27 15:13:55', '2026-01-27 15:13:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_vitamin`
--

CREATE TABLE `catatan_vitamin` (
  `id_catatan_vitamin` bigint(20) UNSIGNED NOT NULL,
  `id_vitamin` bigint(20) UNSIGNED NOT NULL,
  `jenis_vitamin` varchar(255) NOT NULL,
  `dosis` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `waktu` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kandang`
--

CREATE TABLE `kandang` (
  `id_kandang` bigint(10) UNSIGNED NOT NULL,
  `nama_kandang` varchar(255) NOT NULL,
  `lokasi_kandang` varchar(255) NOT NULL,
  `kondisi_kandang` varchar(255) NOT NULL,
  `gambar_kandang` varchar(255) NOT NULL,
  `kapasitas_kandang` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kandang`
--

INSERT INTO `kandang` (`id_kandang`, `nama_kandang`, `lokasi_kandang`, `kondisi_kandang`, `gambar_kandang`, `kapasitas_kandang`, `created_at`, `updated_at`) VALUES
(2, 'Kandang 1', 'Ayunan', 'Rusak', 'Kandang Ayam20250616125808.jpg', 2500, '2025-06-15 16:58:08', '2025-06-16 13:36:52'),
(3, 'Kandang 1A', 'Ayunan', 'Baik', 'Kandang Ayam20250616020420.jpg', 2000, '2025-06-15 18:04:20', '2025-06-15 18:04:20'),
(4, 'Kandang 2', 'Ayunan', 'Sangat Baik', 'Kandang Ayam20250616020441.jpg', 1200, '2025-06-15 18:04:41', '2025-06-16 13:44:59'),
(5, 'Kandang 2C', 'Ayunan', 'Baik', 'Kandang Ayam20250616020528.jpg', 3100, '2025-06-15 18:05:28', '2025-06-15 18:05:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_anggota`
--

CREATE TABLE `kategori_anggota` (
  `id_kategori_anggota` int(10) UNSIGNED NOT NULL,
  `nama_kategori_anggota` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_anggota`
--

INSERT INTO `kategori_anggota` (`id_kategori_anggota`, `nama_kategori_anggota`, `created_at`, `updated_at`) VALUES
(1, 'Anggota', '2024-02-20 05:55:13', '2024-02-20 05:55:13'),
(2, 'Pengurus', '2024-02-20 05:55:30', '2024-02-20 05:55:30');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_bibit`
--

CREATE TABLE `kategori_bibit` (
  `id_kategori_bibit` int(10) UNSIGNED NOT NULL,
  `nama_kategori_bibit` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_bibit`
--

INSERT INTO `kategori_bibit` (`id_kategori_bibit`, `nama_kategori_bibit`, `created_at`, `updated_at`) VALUES
(1, 'Ringan', '2025-04-25 01:52:58', '2025-04-25 01:52:58'),
(2, 'Medium', '2025-04-25 01:53:13', '2025-04-25 01:53:13'),
(3, 'Berat', '2025-04-25 01:53:21', '2025-04-25 01:53:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_pakan`
--

CREATE TABLE `kategori_pakan` (
  `id_kategori_pakan` int(10) UNSIGNED NOT NULL,
  `nama_kategori_pakan` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_pakan`
--

INSERT INTO `kategori_pakan` (`id_kategori_pakan`, `nama_kategori_pakan`, `created_at`, `updated_at`) VALUES
(4, 'Alami', '2025-06-15 15:26:30', '2025-06-16 12:45:40'),
(5, 'Buatan', '2025-06-16 12:45:48', '2025-06-16 12:45:48');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_user`
--

CREATE TABLE `kategori_user` (
  `id_kategori_user` int(10) UNSIGNED NOT NULL,
  `nama_kategori_user` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_user`
--

INSERT INTO `kategori_user` (`id_kategori_user`, `nama_kategori_user`, `created_at`, `updated_at`) VALUES
(4, 'Petugas Kandang', '2025-04-24 12:53:42', '2025-04-24 12:53:42'),
(5, 'Owner', '2025-04-24 12:53:55', '2025-04-24 12:53:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_vitamin`
--

CREATE TABLE `kategori_vitamin` (
  `id_kategori_vitamin` int(10) UNSIGNED NOT NULL,
  `nama_kategori_vitamin` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `kategori_vitamin`
--

INSERT INTO `kategori_vitamin` (`id_kategori_vitamin`, `nama_kategori_vitamin`, `created_at`, `updated_at`) VALUES
(4, 'Vitamin A, D, E, K', '2025-06-15 15:41:16', '2025-06-16 13:01:02'),
(5, 'Vitamin B Kompleks', '2025-06-16 13:01:18', '2025-06-16 13:01:18'),
(6, 'Vitamin C', '2025-06-16 13:01:37', '2025-06-16 13:01:37');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2024_02_20_141318_create_sessions_table', 1),
(7, '2024_02_20_145226_kategori_anggota', 2),
(8, '2025_06_16_131054_create_catatan_pakans_table', 3),
(9, '2025_06_16_134417_catatan_vitamin', 4),
(10, '2025_06_16_140842_create_catatan_kondisi_ayam_table', 5),
(11, '2025_06_16_193346_create_pengadaan_stok_table', 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `pakan`
--

CREATE TABLE `pakan` (
  `id_pakan` bigint(10) UNSIGNED NOT NULL,
  `id_kategori_pakan` int(11) NOT NULL,
  `nama_pakan` varchar(255) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `deskripsi_pakan` text NOT NULL,
  `stok_pakan` varchar(255) NOT NULL,
  `biaya_pakan` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pakan`
--

INSERT INTO `pakan` (`id_pakan`, `id_kategori_pakan`, `nama_pakan`, `supplier`, `deskripsi_pakan`, `stok_pakan`, `biaya_pakan`, `created_at`, `updated_at`) VALUES
(4, 4, 'Ubi/Singkong Cincang', 'PT Maju Mundur', 'Sumber karbohidrat, perlu diolah agar mudah dicerna.', '10', 65000, '2025-06-16 12:55:32', '2026-01-27 15:13:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `pemasukan`
--

CREATE TABLE `pemasukan` (
  `id_pemasukan` int(10) UNSIGNED NOT NULL,
  `keterangan_pemasukan` varchar(255) NOT NULL,
  `nominal_pemasukan` float NOT NULL,
  `tanggal_pemasukan` date NOT NULL,
  `bukti_pemasukan` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pemasukan`
--

INSERT INTO `pemasukan` (`id_pemasukan`, `keterangan_pemasukan`, `nominal_pemasukan`, `tanggal_pemasukan`, `bukti_pemasukan`, `created_at`, `updated_at`) VALUES
(1, 'Modal Awal', 100000000, '2025-06-16', 'Pemasukan20250616083238.png', '2025-06-16 12:32:38', '2025-06-16 12:32:38');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengadaan_stok`
--

CREATE TABLE `pengadaan_stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `item_id` int(11) NOT NULL,
  `jenis` varchar(255) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengadaan_stok`
--

INSERT INTO `pengadaan_stok` (`id`, `user_id`, `item_id`, `jenis`, `jumlah`, `keterangan`, `status`, `created_at`, `updated_at`) VALUES
(1, 32, 4, 'pakan', 50, '50 Karung', 'done', '2026-01-27 15:18:40', '2026-01-27 15:20:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengeluaran`
--

CREATE TABLE `pengeluaran` (
  `id_pengeluaran` int(10) UNSIGNED NOT NULL,
  `keterangan_pengeluaran` varchar(255) NOT NULL,
  `nominal_pengeluaran` float NOT NULL,
  `tanggal_pengeluaran` date NOT NULL,
  `bukti_pengeluaran` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `pengeluaran`
--

INSERT INTO `pengeluaran` (`id_pengeluaran`, `keterangan_pengeluaran`, `nominal_pengeluaran`, `tanggal_pengeluaran`, `bukti_pengeluaran`, `created_at`, `updated_at`) VALUES
(1, 'Pengadaan Pakan Manual: Jagung (jumlah: 20)', 1700000, '2025-06-16', NULL, '2025-06-16 12:53:00', '2025-06-16 12:53:00'),
(2, 'Pengadaan Pakan Ubi/Singkong Cincang jumlah 20', 1300000, '2025-06-16', NULL, '2025-06-16 12:55:32', '2025-06-16 12:55:32'),
(3, 'Pengadaan Vitamin Vitamin A jumlah 20', 900000, '2025-06-16', NULL, '2025-06-16 13:02:24', '2025-06-16 13:02:24'),
(4, 'Pengadaan Vitamin Vitamin D jumlah 10', 730000, '2025-06-16', NULL, '2025-06-16 13:03:16', '2025-06-16 13:03:16'),
(5, 'Pengadaan Vitamin B3 jumlah 10', 640000, '2025-06-16', NULL, '2025-06-16 13:04:12', '2025-06-16 13:04:12'),
(6, 'Pengadaan Vitamin Vitamin C jumlah 15', 1800000, '2025-06-16', NULL, '2025-06-16 13:04:49', '2025-06-16 13:04:49'),
(7, 'Pengadaan Vitsmin Vitamin D (jumlah: 5)', 510000, '2025-06-16', NULL, '2025-06-16 13:07:30', '2025-06-16 13:07:30'),
(8, 'Pengadaan Pakan: Ubi/Singkong Cincang (jumlah: 50)', 3250000, '2026-01-27', NULL, '2026-01-27 15:20:21', '2026-01-27 15:20:21');

-- --------------------------------------------------------

--
-- Struktur dari tabel `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eL4MHwtbFIUnrrDNsZIkEgpAy6S7IVNHD7PqclTY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiWnVMMDA3MnVWcFYxd2d5ZTVoWVlERkdaYzVqQjRZTXd2blAwcFZ5dSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9sb2dpbiI7fX0=', 1769524270),
('nHJIYjGVr0YOwkB4AicebZli2quKIeMiOU7zqQpl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiQXU3MWxxUEhDbE9ock9UTXJlOVh5d0ZjMGhFbk12YkdTeVBxWXlDNiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9rYW5kYW5nIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMiRWd0ozeUJ0Ykd5d0lVTjJJbm5Sa2RPYUtVQWouZ2F6dE14amZSR3p1ektMSXFNdmUyUnguTyI7fQ==', 1769523856),
('YCRuF75dFeMSLGR7kEWoNU4SMNyT88btx2qnqb65', 32, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibktyRUV6MEFHbHlMaHRHY3hvcE1RbjRHQzc1UHN6ZWFlR1pNMjdqeiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9kYXNoYm9hcmQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTozMjtzOjIxOiJwYXNzd29yZF9oYXNoX3NhbmN0dW0iO3M6NjA6IiQyeSQxMiRJMXE4M280UGNWNEpuOEVhaXlnSFFlOEtNRVkzM0FManY2QVU2OHhJTTAzVFQ1UW52NFkxeSI7fQ==', 1769848044);

-- --------------------------------------------------------

--
-- Struktur dari tabel `setting`
--

CREATE TABLE `setting` (
  `id_setting` int(10) UNSIGNED NOT NULL,
  `instansi_setting` varchar(255) NOT NULL,
  `pimpinan_setting` varchar(255) NOT NULL,
  `logo_setting` varchar(255) NOT NULL,
  `favicon_setting` varchar(255) NOT NULL,
  `tentang_setting` text NOT NULL,
  `misi_setting` text DEFAULT NULL,
  `visi_setting` text DEFAULT NULL,
  `keyword_setting` varchar(255) NOT NULL,
  `alamat_setting` varchar(255) NOT NULL,
  `instagram_setting` varchar(255) NOT NULL,
  `youtube_setting` varchar(255) NOT NULL,
  `email_setting` varchar(255) NOT NULL,
  `no_hp_setting` varchar(255) NOT NULL,
  `maps_setting` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `setting`
--

INSERT INTO `setting` (`id_setting`, `instansi_setting`, `pimpinan_setting`, `logo_setting`, `favicon_setting`, `tentang_setting`, `misi_setting`, `visi_setting`, `keyword_setting`, `alamat_setting`, `instagram_setting`, `youtube_setting`, `email_setting`, `no_hp_setting`, `maps_setting`, `created_at`, `updated_at`) VALUES
(2, 'Ternak Asih Mandiri', 'I Made Miasa', 'Screenshot (80).png', 'Screenshot (80).png', 'Aplikasi Sistem Informasi Manajemen Ayam Broiler', '-. Menyediakan sistem manajemen data yang terintegrasi dan mudah digunakan untuk seluruh aktivitas peternakan ayam pedaging, mulai dari pencatatan harian hingga keuangan.\r\n-. Mendukung pengambilan keputusan berbasis data melalui pelaporan stok, pertumbuhan ayam, pengeluaran, dan pemasukan secara real-time.\r\n-. Meningkatkan transparansi dan akuntabilitas dalam proses pengajuan kebutuhan oleh anak kandang dan persetujuan oleh manajemen.\r\n-. Mendorong efisiensi operasional melalui sistem pemantauan penggunaan pakan, vitamin, dan kesehatan ayam yang terdokumentasi dengan baik.\r\n-. Mendukung pertumbuhan usaha dengan menciptakan sistem yang fleksibel dan dapat disesuaikan untuk berbagai skala usaha ayam pedaging.', 'Menjadi solusi digital terdepan dalam mengelola usaha ayam pedaging secara efisien, transparan, dan berkelanjutan.', 'Ternak Asih Mandiri', 'Desa Ayunan, Abiansemal, Badung - Bali', 'roberth_colln', 'Ternak Asih Mandiri', 'office@ternakasihmandiri.id', '6282124944770', 'https://www.google.com/maps/embed?pb=!4v1745495474599!6m8!1m7!1sgosmnApV_AF4jGiFccDzrA!2m2!1d-8.489650231448428!2d115.2001738618761!3f269.3723398096992!4f3.6950114831357013!5f0.7820865974627469', NULL, '2025-06-16 14:09:10');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL,
  `jenis_kelamin` varchar(30) DEFAULT NULL,
  `tanggal_lahir` date DEFAULT NULL,
  `tempat_lahir` varchar(255) DEFAULT NULL,
  `id_kategori_user` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `current_team_id` bigint(20) UNSIGNED DEFAULT NULL,
  `profile_photo_path` varchar(2048) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `no_hp`, `alamat`, `status`, `jenis_kelamin`, `tanggal_lahir`, `tempat_lahir`, `id_kategori_user`, `foto`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `current_team_id`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'admin@gmail.com', NULL, '$2y$12$VwJ3yBtbGywIUN2InnRkdOaKUAj.gaztMxjfRGzuzKLIqMve2Rx.O', '082124944770', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(32, 'Wahyu', 'wahyu@gmail.com', NULL, '$2y$12$I1q83o4PcV4Jn8EaiygHQe8KMEY33ALjv6AU68xIM03TT5Qnv4Y1y', '08123456887', 'Desa Ayunan, Abiansemal, badung - Bali', NULL, 'Laki-laki', '2025-04-24', 'Abiansemal', 4, 'Foto20250424093126.png', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-24 13:31:26', '2025-04-24 13:31:26'),
(33, 'Pak Made Miasa', 'ternakasihmandiri@gmail.com', NULL, '$2y$12$7SXJoRuihAfEndahN6TX..0ZufeAjRzC3ji4ksM8xfDXUrT17P31O', '08123456887', 'Desa Ayunan, Abiansemal, badung - Bali', NULL, 'Laki-laki', '2025-04-24', 'Abiansemal', 5, 'Foto20250424093328.png', NULL, NULL, NULL, NULL, NULL, NULL, '2025-04-24 13:33:28', '2025-04-24 13:33:28');

-- --------------------------------------------------------

--
-- Struktur dari tabel `vitamin`
--

CREATE TABLE `vitamin` (
  `id_vitamin` bigint(10) UNSIGNED NOT NULL,
  `id_kategori_vitamin` int(11) NOT NULL,
  `nama_vitamin` varchar(255) NOT NULL,
  `supplier` varchar(255) NOT NULL,
  `deskripsi_vitamin` text NOT NULL,
  `stok_vitamin` varchar(255) NOT NULL,
  `biaya_vitamin` float DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data untuk tabel `vitamin`
--

INSERT INTO `vitamin` (`id_vitamin`, `id_kategori_vitamin`, `nama_vitamin`, `supplier`, `deskripsi_vitamin`, `stok_vitamin`, `biaya_vitamin`, `created_at`, `updated_at`) VALUES
(3, 4, 'Vitamin A', 'PT Maju Mundur', 'Penting untuk penglihatan, pertumbuhan, dan sistem kekebalan tubuh ayam.', '10', 45000, '2025-06-16 13:02:24', '2025-06-16 13:10:43'),
(4, 4, 'Vitamin D', 'PT Maju Mundur', 'Berperan dalam penyerapan kalsium dan fosfor, penting untuk pembentukan tulang dan telur.', '10', 73000, '2025-06-16 13:03:16', '2025-06-16 13:03:16'),
(5, 5, 'B3', 'PT Maju Mundur', 'produksi energi dan fungsi saraf.', '10', 64000, '2025-06-16 13:04:12', '2025-06-16 13:04:12'),
(6, 6, 'Vitamin C', 'PT Maju Mundur', 'Berfungsi sebagai antioksidan dan berperan dalam menjaga kesehatan sistem kekebalan tubuh.', '15', 120000, '2025-06-16 13:04:49', '2025-06-16 13:04:49'),
(7, 4, 'Vitamin D', 'PT Maju Mundur', 'Berperan dalam penyerapan kalsium dan fosfor, penting untuk pembentukan tulang dan telur.', '5', 102000, '2025-06-16 13:07:30', '2025-06-16 13:07:30');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `bibit`
--
ALTER TABLE `bibit`
  ADD PRIMARY KEY (`id_bibit`);

--
-- Indeks untuk tabel `catatan_kondisi_ayam`
--
ALTER TABLE `catatan_kondisi_ayam`
  ADD PRIMARY KEY (`id_catatan_kondisi`),
  ADD KEY `catatan_kondisi_ayam_id_kandang_foreign` (`id_kandang`);

--
-- Indeks untuk tabel `catatan_pakan`
--
ALTER TABLE `catatan_pakan`
  ADD PRIMARY KEY (`id_catatan`),
  ADD KEY `catatan_pakan_id_pakan_foreign` (`id_pakan`);

--
-- Indeks untuk tabel `catatan_vitamin`
--
ALTER TABLE `catatan_vitamin`
  ADD PRIMARY KEY (`id_catatan_vitamin`),
  ADD KEY `catatan_vitamin_id_vitamin_foreign` (`id_vitamin`);

--
-- Indeks untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indeks untuk tabel `kandang`
--
ALTER TABLE `kandang`
  ADD PRIMARY KEY (`id_kandang`);

--
-- Indeks untuk tabel `kategori_anggota`
--
ALTER TABLE `kategori_anggota`
  ADD PRIMARY KEY (`id_kategori_anggota`);

--
-- Indeks untuk tabel `kategori_bibit`
--
ALTER TABLE `kategori_bibit`
  ADD PRIMARY KEY (`id_kategori_bibit`);

--
-- Indeks untuk tabel `kategori_pakan`
--
ALTER TABLE `kategori_pakan`
  ADD PRIMARY KEY (`id_kategori_pakan`);

--
-- Indeks untuk tabel `kategori_user`
--
ALTER TABLE `kategori_user`
  ADD PRIMARY KEY (`id_kategori_user`);

--
-- Indeks untuk tabel `kategori_vitamin`
--
ALTER TABLE `kategori_vitamin`
  ADD PRIMARY KEY (`id_kategori_vitamin`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pakan`
--
ALTER TABLE `pakan`
  ADD PRIMARY KEY (`id_pakan`);

--
-- Indeks untuk tabel `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indeks untuk tabel `pemasukan`
--
ALTER TABLE `pemasukan`
  ADD PRIMARY KEY (`id_pemasukan`);

--
-- Indeks untuk tabel `pengadaan_stok`
--
ALTER TABLE `pengadaan_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengadaan_stok_user_id_foreign` (`user_id`);

--
-- Indeks untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  ADD PRIMARY KEY (`id_pengeluaran`);

--
-- Indeks untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indeks untuk tabel `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indeks untuk tabel `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id_setting`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indeks untuk tabel `vitamin`
--
ALTER TABLE `vitamin`
  ADD PRIMARY KEY (`id_vitamin`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `bibit`
--
ALTER TABLE `bibit`
  MODIFY `id_bibit` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `catatan_kondisi_ayam`
--
ALTER TABLE `catatan_kondisi_ayam`
  MODIFY `id_catatan_kondisi` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `catatan_pakan`
--
ALTER TABLE `catatan_pakan`
  MODIFY `id_catatan` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `catatan_vitamin`
--
ALTER TABLE `catatan_vitamin`
  MODIFY `id_catatan_vitamin` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kandang`
--
ALTER TABLE `kandang`
  MODIFY `id_kandang` bigint(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_anggota`
--
ALTER TABLE `kategori_anggota`
  MODIFY `id_kategori_anggota` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kategori_bibit`
--
ALTER TABLE `kategori_bibit`
  MODIFY `id_kategori_bibit` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `kategori_pakan`
--
ALTER TABLE `kategori_pakan`
  MODIFY `id_kategori_pakan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_user`
--
ALTER TABLE `kategori_user`
  MODIFY `id_kategori_user` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kategori_vitamin`
--
ALTER TABLE `kategori_vitamin`
  MODIFY `id_kategori_vitamin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT untuk tabel `pakan`
--
ALTER TABLE `pakan`
  MODIFY `id_pakan` bigint(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `pemasukan`
--
ALTER TABLE `pemasukan`
  MODIFY `id_pemasukan` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengadaan_stok`
--
ALTER TABLE `pengadaan_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `pengeluaran`
--
ALTER TABLE `pengeluaran`
  MODIFY `id_pengeluaran` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `setting`
--
ALTER TABLE `setting`
  MODIFY `id_setting` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `vitamin`
--
ALTER TABLE `vitamin`
  MODIFY `id_vitamin` bigint(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `catatan_kondisi_ayam`
--
ALTER TABLE `catatan_kondisi_ayam`
  ADD CONSTRAINT `catatan_kondisi_ayam_id_kandang_foreign` FOREIGN KEY (`id_kandang`) REFERENCES `kandang` (`id_kandang`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_pakan`
--
ALTER TABLE `catatan_pakan`
  ADD CONSTRAINT `catatan_pakan_id_pakan_foreign` FOREIGN KEY (`id_pakan`) REFERENCES `pakan` (`id_pakan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_vitamin`
--
ALTER TABLE `catatan_vitamin`
  ADD CONSTRAINT `catatan_vitamin_id_vitamin_foreign` FOREIGN KEY (`id_vitamin`) REFERENCES `vitamin` (`id_vitamin`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pengadaan_stok`
--
ALTER TABLE `pengadaan_stok`
  ADD CONSTRAINT `pengadaan_stok_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
