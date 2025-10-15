-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 05, 2025 at 07:20 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_dpm`
--

-- --------------------------------------------------------

--
-- Table structure for table `anggota_dpm`
--

CREATE TABLE `anggota_dpm` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `jabatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fakultas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `semester` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `anggota_dpm`
--

INSERT INTO `anggota_dpm` (`id`, `nama`, `jabatan`, `fakultas`, `prodi`, `semester`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Arzetty Putri Al Zuhni', 'Ketua Umun', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '4', NULL, '2025-07-30 00:34:10', '2025-07-30 00:34:10'),
(2, 'Cahyo Qolbu Isrobbany', 'Wakil Ketua', 'Fakultas Sains dan Teknologi', 'Informatika', '4', '1753862311.jpg', '2025-07-30 00:35:18', '2025-07-30 00:58:31'),
(3, 'Tsalis Rifa Ardiyamti', 'Sekretaris 1', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Matematika', '2', NULL, '2025-07-30 00:36:43', '2025-07-30 00:36:43'),
(4, 'Mellina Agustina', 'Sekretaris 2', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:37:33', '2025-07-30 00:37:33'),
(5, 'Hana Rizky Fauziah', 'Bendahara 1', 'Fakultas Ekonomi dan Bisnis', 'Manajemen', '4', NULL, '2025-07-30 00:38:36', '2025-07-30 00:38:36'),
(6, 'Vidia Arien Dwi Saputri', 'Bendahara 2', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:39:24', '2025-07-30 00:39:24'),
(7, 'Alwi Tsabit Khoeri', 'Koor Komisi A', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:40:01', '2025-07-30 00:40:01'),
(8, 'Nur Matin', 'Anggota Komisi A', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:40:34', '2025-07-30 00:40:34'),
(9, 'Annisa Salsabila', 'Anggota Komisi A', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Bahasa Indonesia', '2', NULL, '2025-07-30 00:41:14', '2025-07-30 00:41:14'),
(10, 'Triana Adilia Putri', 'Koor Komisi B', 'Fakultas Sains dan Teknologi', 'Sistem Informasi', '4', NULL, '2025-07-30 00:41:51', '2025-07-30 00:41:51'),
(11, 'Savana Fadilatul Sefty', 'Anggota Komisi B', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Bahasa Indonesia', '2', NULL, '2025-07-30 00:43:50', '2025-07-30 00:43:50'),
(12, 'Siti Khumairoh Dwi Murdati', 'Anggota Komisi B', 'Fakultas Ilmu Sosial dan Politik', 'Ilmu Komunikasi', '2', NULL, '2025-07-30 00:45:06', '2025-07-30 00:45:06'),
(13, 'Resa Nurul Nadiffah', 'Koor Komisi C', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '4', NULL, '2025-07-30 00:46:17', '2025-07-30 00:46:17'),
(14, 'Zalfa Putri Lestari', 'Anggota Komisi C', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:46:58', '2025-07-30 00:46:58'),
(15, 'Muhammad Haedar A', 'Anggota Komisi C', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Guru Sekolah Dasar', '2', NULL, '2025-07-30 00:47:41', '2025-07-30 00:47:41'),
(16, 'Wawan Mulyana', 'Anggota Komisi C', 'Fakultas Sains dan Teknologi', 'Teknik Elektro', '2', NULL, '2025-07-30 00:48:17', '2025-07-30 00:48:17'),
(17, 'Gema Satria Granadi', 'Koor Komisi D', 'Fakultas Ekonomi dan Bisnis', 'Akuntansi', '2', NULL, '2025-07-30 00:48:59', '2025-07-30 00:48:59'),
(18, 'Kirania Bunga Ayulia', 'Anggota Komisi D', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Bahasa Inggris', '2', NULL, '2025-07-30 00:50:02', '2025-07-30 00:50:02'),
(19, 'Bunga Sasli Ramadhani', 'Koor Kominfo', 'Fakultas Sains dan Teknologi', 'Agribisnis', '2', NULL, '2025-07-30 00:50:57', '2025-07-30 00:50:57'),
(20, 'Salma Nadia', 'Anggota Kominfo', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Bahasa Indonesia', '2', NULL, '2025-07-30 00:52:10', '2025-07-30 00:52:10'),
(21, 'Siti Nursukma Lestari', 'Anggota Kominfo', 'Fakultas Keguruan dan Ilmu Pendidikan', 'Pendidikan Bahasa Inggris', '2', NULL, '2025-07-30 00:53:02', '2025-07-30 00:53:02');

-- --------------------------------------------------------

--
-- Table structure for table `aspirasi_mahasiswa`
--

CREATE TABLE `aspirasi_mahasiswa` (
  `id` bigint UNSIGNED NOT NULL,
  `nama` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `aspirasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fakultas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prodi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `aspirasi_mahasiswa`
--

INSERT INTO `aspirasi_mahasiswa` (`id`, `nama`, `nim`, `aspirasi`, `status`, `created_at`, `updated_at`, `fakultas`, `prodi`) VALUES
(1, 'admin', '4444', 'test', 'Menunggu', '2025-08-04 03:08:51', '2025-08-04 03:08:51', 'fst', 'inf'),
(2, 'admin', '4444', 'test', 'Menunggu', '2025-08-04 03:12:01', '2025-08-04 03:12:01', 'fst', 'inf'),
(3, 'admin', '4444', 'test', 'Menunggu', '2025-08-04 03:13:19', '2025-08-04 03:13:19', 'fst', 'inf');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `isu_kampus`
--

CREATE TABLE `isu_kampus` (
  `id` bigint UNSIGNED NOT NULL,
  `judul` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `kategori` enum('Kampus','Luar Kampus') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `keaktifan_organisasi`
--

CREATE TABLE `keaktifan_organisasi` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_organisasi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ketua` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pelaksana` date NOT NULL,
  `foto_dokumentasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `keaktifan_organisasi`
--

INSERT INTO `keaktifan_organisasi` (`id`, `nama_organisasi`, `nama_kegiatan`, `nama_ketua`, `prodi`, `nim`, `no_hp`, `tanggal_pelaksana`, `foto_dokumentasi`, `created_at`, `updated_at`) VALUES
(1, 'HMPI', 'test', 'test', 'inf', '222222', '08123456', '2025-08-03', '1754216414_TEST.jpeg', '2025-08-03 03:20:18', '2025-08-03 03:20:18');

-- --------------------------------------------------------

--
-- Table structure for table `komisi`
--

CREATE TABLE `komisi` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_komisi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `ketua` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anggota` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `komisi`
--

INSERT INTO `komisi` (`id`, `nama_komisi`, `deskripsi`, `ketua`, `anggota`, `foto`, `created_at`, `updated_at`) VALUES
(1, 'Komisi A', 'test', 'admin', 'a,b,c,d', '1754229557_TEST.jpeg', '2025-08-03 05:17:10', '2025-08-03 06:59:23'),
(2, 'Komisi A', 'p', 'Admin', '1,2,3,4', '1754377531_TEST.jpeg', '2025-08-05 00:05:32', '2025-08-05 00:05:32');

-- --------------------------------------------------------

--
-- Table structure for table `lpj_kegiatan`
--

CREATE TABLE `lpj_kegiatan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_organisasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pelaksanaan` date NOT NULL,
  `file_lpj` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2025_07_22_120537_create_anggota_dpm_table', 1),
(5, '2025_07_22_150238_create_visi_misi_table', 1),
(6, '2025_07_22_152008_create_aspirasi_mahasiswa_table', 1),
(7, '2025_07_22_165155_create_isu_kampus_table', 1),
(8, '2025_07_25_061856_add_fakultas_prodi_to_aspirasi_mahasiswa_table', 1),
(9, '2025_07_26_193055_add_semester_to_anggota_dpm_table', 1),
(10, '2025_07_27_131004_create_keaktifan_organisasi_table', 1),
(12, '2025_08_02_124730_create_lpj_kegiatan_table', 2),
(15, '2025_08_03_062829_create_proposal_kegiatan_table', 3),
(17, '2025_08_03_082259_add_foto_to_keaktifan_organisasi_table', 4),
(18, '2025_08_03_112545_create_komisi_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proposal_kegiatan`
--

CREATE TABLE `proposal_kegiatan` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_organisasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_kegiatan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_ketua` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prodi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_hp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_pelaksanaan` date NOT NULL,
  `file_proposal` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `last_name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Dewan Perwakilan Mahasiswa', '2025/2026', 'dewanpmupb@gmail.com', NULL, '$2y$10$86PuFXcgzbf4NAaIB9geUOa9oaB0egvIa1W8ahdMeuTULo/qPTENa', 'offmvW7QhrbSRtWHyRX8rtp3ZVagSiVNIlJ8Wjsgj4j60HLraBuFdrZ6Zh7Z', '2025-07-30 00:29:32', '2025-07-30 00:29:32');

-- --------------------------------------------------------

--
-- Table structure for table `visi_misi`
--

CREATE TABLE `visi_misi` (
  `id` bigint UNSIGNED NOT NULL,
  `visi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `misi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `visi_misi`
--

INSERT INTO `visi_misi` (`id`, `visi`, `misi`, `created_at`, `updated_at`) VALUES
(1, '\"Menjadi lembaga legislatif yang efektif, transparan, dan responsif terhadap kebutuhan anggota dan mahasiswa peradaban.\"', '1. Meningkatkan Kualitas Legislasi: Menghasilkan produk legislasi yang berkualitas, efektif, dan responsif terhadap kebutuhan masyarakat.\r\n2. Meningkatkan Transparansi dan Akuntabilitas: Meningkatkan transparansi dan akuntabilitas dalam proses legislasi dan pengelolaan lembaga legislatif.\r\n3. ⁠Membangun komunikasi yang efektif antara mahasiswa, organisasi, dan pihak kampus.', '2025-07-30 00:32:10', '2025-07-30 00:32:10');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `anggota_dpm`
--
ALTER TABLE `anggota_dpm`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `aspirasi_mahasiswa`
--
ALTER TABLE `aspirasi_mahasiswa`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `isu_kampus`
--
ALTER TABLE `isu_kampus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `keaktifan_organisasi`
--
ALTER TABLE `keaktifan_organisasi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `komisi`
--
ALTER TABLE `komisi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lpj_kegiatan`
--
ALTER TABLE `lpj_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `proposal_kegiatan`
--
ALTER TABLE `proposal_kegiatan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `visi_misi`
--
ALTER TABLE `visi_misi`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `anggota_dpm`
--
ALTER TABLE `anggota_dpm`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `aspirasi_mahasiswa`
--
ALTER TABLE `aspirasi_mahasiswa`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `isu_kampus`
--
ALTER TABLE `isu_kampus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `keaktifan_organisasi`
--
ALTER TABLE `keaktifan_organisasi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `komisi`
--
ALTER TABLE `komisi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `lpj_kegiatan`
--
ALTER TABLE `lpj_kegiatan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `proposal_kegiatan`
--
ALTER TABLE `proposal_kegiatan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `visi_misi`
--
ALTER TABLE `visi_misi`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
