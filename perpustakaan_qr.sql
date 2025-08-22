-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 16 Agu 2025 pada 10.52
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
-- Database: `perpustakaan_qr`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `buku`
--

CREATE TABLE `buku` (
  `id` int(11) NOT NULL,
  `kode_buku` varchar(20) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `penulis` varchar(100) NOT NULL,
  `tahun` year(4) NOT NULL,
  `penerbit` varchar(100) NOT NULL,
  `stok` int(11) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `cover` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `buku`
--

INSERT INTO `buku` (`id`, `kode_buku`, `judul`, `penulis`, `tahun`, `penerbit`, `stok`, `lokasi`, `kategori`, `cover`, `created_at`, `updated_at`) VALUES
(2, 'BK001', 'Laskar Pelangii', 'Andrea Hirata', '2006', 'Bentang Pustakaaa', 5, 'Rak Fiksi', 'Fiksi', '1755200365_1b9e9ab051e8abeebc13.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(3, 'BK002', 'Negeri 5 Menara', 'Ahmad Fuadi', '2009', 'Gramedia', 7, 'Rak Fiksi', 'Fiksi', '1755200380_c68f4008095056c138d9.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(4, 'BK003', 'Atomic Habits', 'James Clear', '2018', 'Avery', 12, 'Rak Psikologi', 'Pengembangan Diri', '1755200956_f1898d98b73e7d558e1b.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(5, 'BK004', 'Sapiens', 'Yuval Noah Harari', '2011', 'Harvill Secker', 5, 'Rak Sejarah', 'Sejarah', '1755200439_cfa2b5a65ca9f3f4f6a0.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(6, 'BK005', 'Filosofi Teras', 'Henry Manampiring', '2019', 'Kompas', 6, 'Rak Filsafat', 'Filsafat', '1755200533_d2dbc9f1bae111e1eb08.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(7, 'BK006', 'Bumi', 'Tere Liye', '2014', 'Gramedia', 15, 'Rak Fiksi', 'Fiksi Remaja', '1755200550_5da15a53133379dbe792.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(8, 'BK007', 'Rich Dad Poor Dad', 'Robert T. Kiyosaki', '2000', 'Plata Publishing', 7, 'Rak Ekonomi', 'Ekonomi', '1755200571_a14bd5d65ee111e96b6b.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(9, 'BK008', 'The Power of Habit', 'Charles Duhigg', '2012', 'Random House', 9, 'Rak Psikologi', 'Pengembangan Diri', '1755200589_500b1ba2829811375bba.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(10, 'BK009', 'Pulang', 'Tere Liye', '2015', 'Gramedia', 9, 'Rak Fiksi', 'Drama', '1755200604_97b57db875b3d1f6d3d3.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(11, 'BK010', 'Dilan 1990', 'Pidi Baiq', '2014', 'Pastel Books', 10, 'Rak Fiksi', 'Romansa', '1755200622_bd46b3faff2b9c54a640.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(12, 'BK011', 'Ensiklopedia Sains', 'DK Publishing', '2010', 'DK', 4, 'Rak Sains', 'Ensiklopedia', '1755200640_6fd53aef373e4b230694.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(13, 'BK012', 'Belajar Python', 'Zed A. Shaw', '2017', 'O\'Reilly', 6, 'Rak Komputer', 'Pemrograman', '1755200668_57662a72a04f596b28fe.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(14, 'BK013', 'Fikih Islam Lengkap', 'Prof. Dr. Wahbah Az-Zuhaili', '2009', 'Gema Insani', 3, 'Rak Agama', 'Agama Islam', '1755200683_e0dab7a057823b586373.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(15, 'BK014', 'Wajah Baru Dunia', 'John Naisbitt', '2001', 'Gramedia', 5, 'Rak Politik', 'Politik', '1755200710_510a8958e973bc3491d8.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(16, 'BK015', 'Matematika SMK Kelas 12', 'Bambang Sugeng', '2020', 'Erlangga', 10, 'Rak Matematika', 'Pendidikan', '1755200736_61af0cf602f96134be9e.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(18, 'BK017', 'Sejarah Indonesia', 'Sartono Kartodirdjo', '1996', 'Balai Pustaka', 5, 'Rak Sejarah', 'Sejarah Nasional', '1755200800_a74517ee76bc7d38b745.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(19, 'BK018', 'Komik Naruto Vol. 1', 'Masashi Kishimoto', '2000', 'Shueisha', 20, 'Rak Komik', 'Komik', '1755200819_6f80ad39419885227a30.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25'),
(20, 'BK019', 'Sistem Informasi Geografis', 'Bambang Suharto', '2018', 'Andi Publisher', 6, 'Rak Teknologi', 'Teknologi ', '1755200851_7d02c0b7fadbff87e312.png', '2025-07-27 17:17:25', '2025-07-27 17:17:25');

-- --------------------------------------------------------

--
-- Struktur dari tabel `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2025-07-27-032300', 'App\\Database\\Migrations\\CreateUsers', 'default', 'App', 1753587027, 1),
(2, '2025-07-27-040718', 'App\\Database\\Migrations\\CreateBuku', 'default', 'App', 1753589268, 2),
(3, '2025-07-27-042316', 'App\\Database\\Migrations\\CreatePeminjaman', 'default', 'App', 1753590240, 3),
(4, '2025-07-27-051549', 'App\\Database\\Migrations\\CreateRakBuku', 'default', 'App', 1753593373, 4),
(5, '2025-07-27-052625', 'App\\Database\\Migrations\\CreateRak', 'default', 'App', 1753594023, 5),
(6, '2025-07-27-075032', 'App\\Database\\Migrations\\CreateBuku', 'default', 'App', 1753602670, 6);

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_buku` int(11) NOT NULL,
  `tanggal_pinjam` date NOT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `status` enum('menunggu','disetujui','ditolak','dikembalikan') NOT NULL DEFAULT 'menunggu',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `id_user`, `id_buku`, `tanggal_pinjam`, `tanggal_kembali`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 2, '2025-07-27', '2025-07-27', 'dikembalikan', '2025-07-27 11:22:48', '2025-07-27 11:39:36'),
(2, 5, 2, '2025-07-27', NULL, 'ditolak', '2025-07-27 11:41:46', '2025-07-27 15:30:10'),
(3, 4, 2, '2025-07-27', NULL, 'ditolak', '2025-07-27 12:12:32', '2025-08-05 09:24:59'),
(4, 9, 2, '2025-08-05', '2025-08-07', 'dikembalikan', '2025-08-05 09:29:35', '2025-08-07 04:24:35'),
(5, 11, 2, '2025-08-07', '2025-08-14', 'dikembalikan', '2025-08-07 04:36:45', '2025-08-14 19:50:05'),
(6, 12, 3, '2025-08-12', '2025-08-12', 'dikembalikan', '2025-08-12 05:40:44', '2025-08-12 05:42:10'),
(7, 12, 10, '2025-08-14', '2025-08-14', 'dikembalikan', '2025-08-14 20:47:37', '2025-08-14 20:48:48'),
(8, 12, 10, '2025-08-14', '2025-08-14', 'dikembalikan', '2025-08-14 21:05:35', '2025-08-14 21:08:20'),
(9, 12, 6, '2025-08-16', '2025-08-16', 'dikembalikan', '2025-08-16 04:40:08', '2025-08-16 04:41:08');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `kode_buku` varchar(20) DEFAULT NULL,
  `judul` varchar(100) DEFAULT NULL,
  `nama_peminjam` varchar(100) DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `denda` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `kode_buku`, `judul`, `nama_peminjam`, `tanggal_kembali`, `denda`) VALUES
(1, 'BK001', 'Laskar Pelangi', 'guru', '2025-07-27', 0),
(2, 'BK001', 'Laskar Pelangii', 'icha', '2025-08-07', 0),
(3, 'BK002', 'Negeri 5 Menara', 'shintya', '2025-08-12', 0),
(4, 'BK001', 'Laskar Pelangii', 'iyaa', '2025-08-14', 0),
(5, 'BK009', 'Pulang', 'shintya', '2025-08-14', 0),
(6, 'BK009', 'Pulang', 'shintya', '2025-08-14', 0),
(7, 'BK005', 'Filosofi Teras', 'shintya', '2025-08-16', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `rak`
--

CREATE TABLE `rak` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_rak` varchar(100) NOT NULL,
  `lokasi` varchar(100) NOT NULL,
  `kategori` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `rak`
--

INSERT INTO `rak` (`id`, `nama_rak`, `lokasi`, `kategori`, `created_at`, `updated_at`) VALUES
(4, 'Rak Fiksi', 'Lantai 1 - Sisi Kiri', 'Fiksi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(5, 'Rak Non-Fiksi', 'Lantai 1 - Sisi Kanan', 'Non-Fiksi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(6, 'Rak Anak-anak', 'Lantai 1 - Pojok Timur', 'Anak-anak', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(7, 'Rak Referensi', 'Lantai 2 - Tengah', 'Referensi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(8, 'Rak Ensiklopedia', 'Lantai 2 - Dekat Jendela', 'Referensi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(9, 'Rak Majalah', 'Lantai Dasar - Sebelah Kasir', 'Majalah', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(10, 'Rak Novel', 'Lantai 1 - Samping Tangga', 'Fiksi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(11, 'Rak Komik', 'Lantai 1 - Sisi Belakang', 'Komik', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(12, 'Rak Teknologi', 'Lantai 2 - Sayap Barat', 'Teknologi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(13, 'Rak Bahasa', 'Lantai 2 - Sayap Timur', 'Bahasa', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(14, 'Rak Sejarah', 'Lantai 2 - Dekat Pintu Masuk', 'Sejarah', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(15, 'Rak Geografi', 'Lantai 2 - Sebelah Peta Dunia', 'Geografi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(16, 'Rak Biografi', 'Lantai 3 - Tengah', 'Biografi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(17, 'Rak Sains', 'Lantai 3 - Pojok Kanan', 'Sains', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(18, 'Rak Agama', 'Lantai 3 - Sisi Utara', 'Agama', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(19, 'Rak Politik', 'Lantai 3 - Sisi Selatan', 'Politik', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(20, 'Rak Psikologi', 'Lantai 3 - Belakang', 'Psikologi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(21, 'Rak Filsafat', 'Lantai 3 - Dekat Toilet', 'Filsafat', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(22, 'Rak Sastra', 'Lantai 4 - Sayap Barat', 'Sastra', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(23, 'Rak Hukum', 'Lantai 4 - Sayap Timur', 'Hukum', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(24, 'Rak Ekonomi', 'Lantai 4 - Tengah', 'Ekonomi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(25, 'Rak Kesehatan', 'Lantai 4 - Sebelah Lift', 'Kesehatan', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(26, 'Rak Kesenian', 'Lantai 4 - Dekat Panggung', 'Seni', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(27, 'Rak Komputer', 'Lantai 4 - Sisi Belakang', 'Teknologi', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(28, 'Rak Matematika', 'Lantai 4 - Dekat Jendela', 'Sains', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(29, 'Rak Pendidikan', 'Lantai 5 - Tengah', 'Pendidikan', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(30, 'Rak Budaya', 'Lantai 5 - Sisi Kiri', 'Budaya', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(31, 'Rak Olahraga', 'Lantai 5 - Sayap Timur', 'Olahraga', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(32, 'Rak Lingkungan', 'Lantai 5 - Dekat Taman Dalam', 'Lingkungan', '2025-07-27 14:11:39', '2025-07-27 14:11:39'),
(33, 'Rak Teknik', 'Lantai 5 - Belakang', 'Teknik', '2025-07-27 14:11:39', '2025-07-27 14:11:39');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('pustakawan','guru','siswa','kepsek','wakil') NOT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin', '$2y$10$Ks4GTKMXFy9Nn4yyCEIQnuon5hNtnkwK0rSHub7F7a841ib8OvwUm', 'Admin Perpus', 'pustakawan', NULL, NULL),
(2, 'marten', '$2y$10$kd/F.adO/HfpYtqjuoytmOQAhCfRwF6Z88LigPvHQNiCrBcSFuXgi', 'marten shandra', 'pustakawan', NULL, NULL),
(3, 'ss', '$2y$10$ltvKGY.Tj9wfsy4dMzwUseX4u3iMWuYhRCPXZoL3qUw6QGobONfT.', 'ss', 'guru', NULL, NULL),
(4, 'guru', '$2y$10$czmfDAxxvtaYX0qWU2uZkuVblMoyus6BRz7ZGmx.GwHyT80A7wUqC', 'guru', 'guru', NULL, NULL),
(5, 'siswa', '$2y$10$lHKol328cQUugYPjApidPuUypDjOXlTYgthLzKFv/lJ5mgshvtsYy', 'siswa', 'siswa', NULL, NULL),
(6, 'kepsek', '$2y$10$ttQEODo7cZzl0I48Nku0meSuKpaChZRV0yAM971kmnDWsGug8pK7O', 'kepala sekolah', 'kepsek', NULL, NULL),
(7, 'dasdas', '$2y$10$wh5OBbcJaJ3EsyVw/46MfeSeu7OgAUvTWF9//w.1Mdat5/PBZoTJq', 'ddasdsad', 'siswa', NULL, NULL),
(8, 'tasya', '$2y$10$5eQ6DLMuPqMk51/9hA1eRu8gfsqUxBP5Rqn6tQ8eAKtLitkWhu7gW', 'tasya', 'siswa', NULL, NULL),
(9, 'icha', '$2y$10$Pj7vr7vbSW6CBwQGHOXaOuHb5Uiz88fEGpHs/Rd00e95aWmyxu83O', 'icha', 'siswa', NULL, NULL),
(10, 'wakil', '$2y$10$wBFDLUV4p2Y781Nqg/TPu.fkMSxLlDJwT1GO3hxa6kQqkhhc6YfBq', 'wakil', 'kepsek', NULL, NULL),
(11, 'iyaa', '$2y$10$A2auQPzK8vkUZEIlI9h6vePvlya9Xu7vA9.iV0VzJIBLBLBc19Cfy', 'iyaa', 'siswa', NULL, NULL),
(12, 'shintya', '$2y$10$f2qjtvGoFlszqAo.yV68vuqI7mSlKS46svvG0JmpbVT5Y6QqfadfK', 'shintya', 'siswa', NULL, NULL),
(13, 'zahra', '$2y$10$/rldRDev53K62BLhERiJmu6J.GTRniSTWtGHjH4D8Ry.LrOyKDFrC', 'zahra', 'siswa', NULL, NULL),
(14, 'rosma yeni', '$2y$10$pSutNWVEgdW4rkb9XWCXYe6KKgWnjol3N9blKuiOGFRbQ05Ytecem', 'rosma yeni', 'guru', NULL, NULL),
(15, 'Kasmarni', '$2y$10$mUsTKJ71JUPtBi3mKZ/Itej9a5YbOKFOdmV/PBJ.SIVDZ5dCyLT3y', 'Kasmarni', '', NULL, NULL),
(16, 'tasyaa', '$2y$10$4TC1pKnM03mDOmdY4djGZOJq6cnwVjUtAWwnWuyuM2/Gp/69GhZCC', 'tasyaa', '', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `buku`
--
ALTER TABLE `buku`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `rak`
--
ALTER TABLE `rak`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `buku`
--
ALTER TABLE `buku`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT untuk tabel `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `rak`
--
ALTER TABLE `rak`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
