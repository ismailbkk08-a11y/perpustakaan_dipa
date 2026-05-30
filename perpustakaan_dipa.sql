-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Waktu pembuatan: 30 Bulan Mei 2026 pada 19.31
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
-- Database: `perpustakaan_dipa`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `kunjungan`
--

CREATE TABLE `kunjungan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL COMMENT 'Nama atau NIM pengunjung',
  `jurusan` varchar(100) NOT NULL,
  `tanggal` date NOT NULL,
  `waktu_masuk` time NOT NULL,
  `tujuan` text NOT NULL COMMENT 'Tujuan kunjungan (bisa multiple, dipisah koma)',
  `catatan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kunjungan`
--

INSERT INTO `kunjungan` (`id`, `nama`, `jurusan`, `tanggal`, `waktu_masuk`, `tujuan`, `catatan`, `created_at`) VALUES
(10, 'syahril', 'Teknik Informatika', '2025-11-12', '19:05:00', 'Mengerjakan Tugas', '', '2025-11-12 11:05:22'),
(11, 'lukman', 'Rekayasa Perangkat Lunak', '2025-11-12', '19:43:00', 'Membaca', '', '2025-11-12 11:43:21'),
(15, 'lukman', 'Sistem Informasi', '2025-11-12', '05:53:00', 'Membaca', '', '2025-11-12 21:53:49'),
(16, 'lukman', 'Teknik Informatika', '2025-11-12', '06:02:00', 'Membaca', '', '2025-11-12 22:02:22'),
(17, 'klir', 'Bisnis Digital', '2025-11-12', '06:25:00', 'Membaca', '', '2025-11-12 22:26:20'),
(18, '54332554353', 'Sistem Informasi', '2025-11-12', '06:27:00', 'Mengerjakan Tugas', '', '2025-11-12 22:28:06'),
(19, 'ismail', 'Teknik Informatika', '2025-11-12', '06:32:00', 'Membaca', '', '2025-11-12 22:33:40'),
(20, 'ical', 'Teknik Informatika', '2025-11-13', '13:31:00', 'Membaca', '', '2025-11-13 05:31:57'),
(21, 'riski', 'Teknik Informatika', '2025-11-18', '10:27:00', 'Membaca', '', '2025-11-18 02:28:10'),
(22, 'mail', 'Teknik Informatika', '2025-11-25', '12:24:00', 'Membaca', '', '2025-11-25 04:25:01');

-- --------------------------------------------------------

--
-- Struktur dari tabel `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nim` varchar(20) NOT NULL,
  `prodi` varchar(50) DEFAULT NULL,
  `hp` varchar(20) DEFAULT NULL,
  `alamat` text DEFAULT NULL,
  `tgl` date NOT NULL,
  `kondisi` varchar(20) DEFAULT 'Baik',
  `kategori` varchar(50) DEFAULT NULL,
  `judul` varchar(200) NOT NULL,
  `status` enum('dipinjam','dikembalikan') DEFAULT 'dipinjam',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `peminjaman`
--

INSERT INTO `peminjaman` (`id`, `nama`, `nim`, `prodi`, `hp`, `alamat`, `tgl`, `kondisi`, `kategori`, `judul`, `status`, `created_at`) VALUES
(1, 'Hidayat', '242302', '', '', '', '2025-11-01', '', '', 'Pemrograman Web Modern', 'dipinjam', '2025-11-10 03:18:34'),
(3, 'canda', '242301', '', '', '', '2025-11-10', '', '', 'belajar python', 'dipinjam', '2025-11-10 03:32:41'),
(4, 'sari', '242300', 'Teknik Informatika', '08900009999', 'jl.sunu', '2025-11-10', 'Baik', 'Buku Nonfiksi', 'Tips dan trick terminal', 'dikembalikan', '2025-11-10 04:38:54'),
(5, 'dani', '242304', 'Bisnis Digital', '08966983922', 'sudiang', '2025-11-11', 'bernoda', 'Buku Nonfiksi', 'etika bisnis', 'dipinjam', '2025-11-11 02:58:34'),
(6, 'fara', '242305', 'Rekayasa Perangkat Lunak', '089669342522', 'jl. lentera pelajar', '2025-11-11', 'Baru', 'Buku Fiksi', 'the jungle', 'dikembalikan', '2025-11-11 02:59:52'),
(7, 'xora', '242308', 'Kewirausahaan', '0893521764321', 'jl.rawa', '2025-11-11', 'robek', 'Buku Nonfiksi', 'manajemen pemasaran', 'dikembalikan', '2025-11-11 03:01:03'),
(8, 'dre', '23238443', '', '', '', '2025-11-12', '', '', 'sss', 'dipinjam', '2025-11-12 10:58:35'),
(9, 'pala', '242330', '', '', '', '2025-11-12', '', '', 'nasional', 'dipinjam', '2025-11-12 11:25:29'),
(10, 'ISMAIL', '242346', '', '', '', '2025-11-12', '', '', 'belajar html', 'dikembalikan', '2025-11-12 22:34:30'),
(11, 'ical', '242359', '', '', '', '2025-11-13', '', '', 'belajar ', 'dikembalikan', '2025-11-13 05:32:41'),
(12, 'riski', '232903', 'Teknik Informatika', '089669333342', 'BTK', '2025-11-18', 'Baru', 'Buku Fiksi', 'madilog', 'dikembalikan', '2025-11-18 02:28:41'),
(13, 'mail', '242346', 'Teknik Informatika', '089669144192', 'btp', '2025-11-25', 'Baru', 'Buku Fiksi', 'madilog', 'dikembalikan', '2025-11-25 04:25:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengembalian`
--

CREATE TABLE `pengembalian` (
  `id` int(11) NOT NULL,
  `peminjaman_id` int(11) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `tanggal_pinjam` date DEFAULT NULL,
  `tanggal_kembali` date DEFAULT NULL,
  `tanggal_dikembalikan` date NOT NULL,
  `denda` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pengembalian`
--

INSERT INTO `pengembalian` (`id`, `peminjaman_id`, `nama`, `judul`, `tanggal_pinjam`, `tanggal_kembali`, `tanggal_dikembalikan`, `denda`, `created_at`) VALUES
(2, 4, 'sari', 'Tips dan trick terminal', '2025-11-10', '2025-11-17', '2025-12-31', 44000, '2025-11-10 04:39:25'),
(3, 7, 'xora', 'manajemen pemasaran', '2025-11-11', '2025-11-18', '2025-11-29', 11000, '2025-11-11 03:02:12'),
(4, 6, 'fara', 'the jungle', '2025-11-11', '2025-11-18', '2025-11-18', 0, '2025-11-11 03:03:25'),
(5, 10, 'ISMAIL', 'belajar html', '2025-11-13', '2025-11-20', '2025-11-30', 10000, '2025-11-12 22:35:09'),
(6, 11, 'ical', 'belajar coding', '2025-11-13', '2025-11-20', '2026-02-13', 85000, '2025-11-13 05:33:12'),
(7, 12, 'riski', 'madilog', '2025-11-18', '2025-11-25', '2026-01-22', 58000, '2025-11-18 02:29:09'),
(8, 13, 'mail', 'madilog', '2025-11-25', '2025-12-02', '2025-11-26', 0, '2025-11-25 04:26:06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_tanggal` (`tanggal`),
  ADD KEY `idx_jurusan` (`jurusan`);

--
-- Indeks untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_nim` (`nim`),
  ADD KEY `idx_status` (`status`);

--
-- Indeks untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD PRIMARY KEY (`id`),
  ADD KEY `peminjaman_id` (`peminjaman_id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `kunjungan`
--
ALTER TABLE `kunjungan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT untuk tabel `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `pengembalian`
--
ALTER TABLE `pengembalian`
  ADD CONSTRAINT `pengembalian_ibfk_1` FOREIGN KEY (`peminjaman_id`) REFERENCES `peminjaman` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
