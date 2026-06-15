-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 12 Jun 2026 pada 10.02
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
-- Database: `olahin2`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `anggaran_user`
--

CREATE TABLE `anggaran_user` (
  `id_anggaran` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `target_bulanan` int(11) NOT NULL DEFAULT 0,
  `total_pengeluaran_aktual` int(11) NOT NULL DEFAULT 0,
  `minggu_ke` int(11) NOT NULL,
  `bulan_tahun` varchar(7) NOT NULL,
  `kategori_terbanyak` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `anggaran_user`
--

INSERT INTO `anggaran_user` (`id_anggaran`, `id_user`, `target_bulanan`, `total_pengeluaran_aktual`, `minggu_ke`, `bulan_tahun`, `kategori_terbanyak`) VALUES
(1, 1, 1200000, 150000, 1, '2026-06', 'Bumbu Dapur'),
(2, 2, 5000000, 2000, 1, '2026-06', 'Daging & Ikan'),
(3, 3, 1500000, 20000, 1, '2026-06', 'Bumbu Dapur');

-- --------------------------------------------------------

--
-- Struktur dari tabel `berita_trending`
--

CREATE TABLE `berita_trending` (
  `id_berita` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `gambar_url` varchar(255) DEFAULT NULL,
  `link_tujuan` varchar(255) NOT NULL,
  `views` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `berita_trending`
--

INSERT INTO `berita_trending` (`id_berita`, `judul`, `gambar_url`, `link_tujuan`, `views`) VALUES
(1, 'Fluktuatif, Harga Cabai Rawit, dari 65 Ribu ke 76 Ribu, Kini Turun 70 rb', 'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?q=80&w=600&auto=format&fit=crop', '#', 120),
(2, 'Permintaan bawang merah meningkat menjelang akhir pekan', 'https://images.unsplash.com/photo-1618512496248-a07fe8376624?q=80&w=600&auto=format&fit=crop', '#', 95),
(3, 'Stok beras nasional aman dan harga terpantau stabil', 'https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=600&auto=format&fit=crop', '#', 240);

-- --------------------------------------------------------

--
-- Struktur dari tabel `catatan_masak`
--

CREATE TABLE `catatan_masak` (
  `id_catatan` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_resep` int(11) NOT NULL,
  `teks_catatan` text DEFAULT NULL,
  `file_audio` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `daftar_belanja`
--

CREATE TABLE `daftar_belanja` (
  `id_belanja` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_bahan` int(11) NOT NULL,
  `jumlah_kurang` decimal(10,2) NOT NULL,
  `status_beli` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori_bahan`
--

CREATE TABLE `kategori_bahan` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kategori_bahan`
--

INSERT INTO `kategori_bahan` (`id_kategori`, `nama_kategori`) VALUES
(5, 'Bahan Pokok'),
(7, 'Buah-buahan'),
(2, 'Bumbu Dapur'),
(3, 'Daging & Ikan'),
(8, 'Lainnya'),
(6, 'Minuman'),
(1, 'Sayuran'),
(4, 'Susu & Telur');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_bahan`
--

CREATE TABLE `master_bahan` (
  `id_bahan` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `nama_bahan` varchar(150) NOT NULL,
  `satuan_terkecil` varchar(50) NOT NULL,
  `harga_estimasi` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_bahan`
--

INSERT INTO `master_bahan` (`id_bahan`, `id_kategori`, `nama_bahan`, `satuan_terkecil`, `harga_estimasi`) VALUES
(1, 3, 'Minyak Goreng', 'ml', 20),
(2, 1, 'Bawang Merah', 'gram', 60),
(3, 2, 'Telur Ayam', 'butir', 1700),
(4, 2, 'Daging Ayam', 'gram', 38),
(5, 1, 'Cabai Rawit', 'gram', 70);

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_kategori`
--

CREATE TABLE `master_kategori` (
  `id_kategori` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_kategori`
--

INSERT INTO `master_kategori` (`id_kategori`, `nama_kategori`) VALUES
(2, 'Daging, Telur & Ikan'),
(1, 'Sayuran & Bumbu'),
(3, 'Sembako & Minyak'),
(4, 'Susu & Keju');

-- --------------------------------------------------------

--
-- Struktur dari tabel `master_resep`
--

CREATE TABLE `master_resep` (
  `id_resep` int(11) NOT NULL,
  `judul_resep` varchar(150) NOT NULL,
  `instruksi_masak` text NOT NULL,
  `kesulitan` enum('Mudah','Sedang','Sulit') DEFAULT 'Mudah',
  `porsi` int(11) NOT NULL DEFAULT 1,
  `waktu_memasak` int(11) NOT NULL,
  `gambar_url` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `master_resep`
--

INSERT INTO `master_resep` (`id_resep`, `judul_resep`, `instruksi_masak`, `kesulitan`, `porsi`, `waktu_memasak`, `gambar_url`) VALUES
(1, 'Telur Dadar Bawang Cabai', '1. Iris bawang merah dan cabai rawit.\n2. Kocok telur dalam mangkuk bersama irisan bawang dan cabai.\n3. Panaskan minyak di wajan.\n4. Goreng telur hingga matang kecokelatan.\n5. Angkat dan sajikan selagi hangat.', 'Mudah', 2, 10, 'https://images.unsplash.com/photo-1626082927389-6cd097cdc6ec?q=80&w=600&auto=format&fit=crop');

-- --------------------------------------------------------

--
-- Struktur dari tabel `stok_user`
--

CREATE TABLE `stok_user` (
  `id_stok` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_bahan` int(11) DEFAULT NULL,
  `nama_bahan_custom` varchar(100) DEFAULT NULL,
  `kategori_custom` varchar(50) DEFAULT NULL,
  `kuantitas` varchar(50) NOT NULL,
  `tanggal_kadaluarsa` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `kategori_mhs` varchar(50) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT 'default.png',
  `deskripsi` text DEFAULT NULL,
  `hobi` varchar(255) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`, `email`, `kategori_mhs`, `foto_profil`, `deskripsi`, `hobi`, `role`) VALUES
(1, 'johndoe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'john@example.com', 'mahasiswa hemat', 'default.png', NULL, NULL, 'user'),
(2, 'admin_kece', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@olahcape.com', NULL, 'default.png', NULL, NULL, 'admin'),
(3, 'farreldafik', '$2y$12$6O/qbuYuRXcwP0S3DcEWb.pI3V4n5r622kzjNJPg9Ps1LwXqQX/hq', 'dafikhaliq@gmail.com', NULL, 'default.png', NULL, NULL, 'user'),
(4, 'admin_olahin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@olahin.com', NULL, 'default.png', NULL, NULL, 'admin');

-- --------------------------------------------------------

--
-- Struktur dari tabel `weekly_grocery`
--

CREATE TABLE `weekly_grocery` (
  `id_grocery` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nama_barang` varchar(150) NOT NULL,
  `kuantitas` varchar(50) NOT NULL,
  `harga` int(11) NOT NULL,
  `kategori` varchar(100) DEFAULT 'Grocery',
  `hari` varchar(20) NOT NULL,
  `minggu_ke` int(11) NOT NULL,
  `bulan_tahun` varchar(7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `weekly_grocery`
--

INSERT INTO `weekly_grocery` (`id_grocery`, `id_user`, `nama_barang`, `kuantitas`, `harga`, `kategori`, `hari`, `minggu_ke`, `bulan_tahun`) VALUES
(1, 1, 'Minyak Goreng 1L', '1 botol', 20000, 'Grocery', 'Senin', 1, '2026-06'),
(2, 1, 'Bawang Merah 250gr', '1 bungkus', 15000, 'Grocery', 'Senin', 1, '2026-06'),
(3, 1, 'Telur Ayam 1kg', '1 pack', 28000, 'Grocery', 'Selasa', 1, '2026-06'),
(4, 2, 'mawang', '1kg', 2000, 'Bumbu Dapur', 'Senin', 1, '2026-06'),
(5, 3, 'bawang', '1kg', 20000, 'Daging & Ikan', 'Senin', 1, '2026-06');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `anggaran_user`
--
ALTER TABLE `anggaran_user`
  ADD PRIMARY KEY (`id_anggaran`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `berita_trending`
--
ALTER TABLE `berita_trending`
  ADD PRIMARY KEY (`id_berita`);

--
-- Indeks untuk tabel `catatan_masak`
--
ALTER TABLE `catatan_masak`
  ADD PRIMARY KEY (`id_catatan`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_resep` (`id_resep`);

--
-- Indeks untuk tabel `daftar_belanja`
--
ALTER TABLE `daftar_belanja`
  ADD PRIMARY KEY (`id_belanja`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_bahan` (`id_bahan`);

--
-- Indeks untuk tabel `kategori_bahan`
--
ALTER TABLE `kategori_bahan`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `master_bahan`
--
ALTER TABLE `master_bahan`
  ADD PRIMARY KEY (`id_bahan`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `master_kategori`
--
ALTER TABLE `master_kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `nama_kategori` (`nama_kategori`);

--
-- Indeks untuk tabel `master_resep`
--
ALTER TABLE `master_resep`
  ADD PRIMARY KEY (`id_resep`);

--
-- Indeks untuk tabel `stok_user`
--
ALTER TABLE `stok_user`
  ADD PRIMARY KEY (`id_stok`),
  ADD KEY `id_user` (`id_user`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indeks untuk tabel `weekly_grocery`
--
ALTER TABLE `weekly_grocery`
  ADD PRIMARY KEY (`id_grocery`),
  ADD KEY `id_user` (`id_user`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `anggaran_user`
--
ALTER TABLE `anggaran_user`
  MODIFY `id_anggaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `berita_trending`
--
ALTER TABLE `berita_trending`
  MODIFY `id_berita` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `catatan_masak`
--
ALTER TABLE `catatan_masak`
  MODIFY `id_catatan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `daftar_belanja`
--
ALTER TABLE `daftar_belanja`
  MODIFY `id_belanja` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `kategori_bahan`
--
ALTER TABLE `kategori_bahan`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT untuk tabel `master_bahan`
--
ALTER TABLE `master_bahan`
  MODIFY `id_bahan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT untuk tabel `master_kategori`
--
ALTER TABLE `master_kategori`
  MODIFY `id_kategori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `master_resep`
--
ALTER TABLE `master_resep`
  MODIFY `id_resep` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `stok_user`
--
ALTER TABLE `stok_user`
  MODIFY `id_stok` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `weekly_grocery`
--
ALTER TABLE `weekly_grocery`
  MODIFY `id_grocery` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `anggaran_user`
--
ALTER TABLE `anggaran_user`
  ADD CONSTRAINT `anggaran_user_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `catatan_masak`
--
ALTER TABLE `catatan_masak`
  ADD CONSTRAINT `catatan_masak_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `catatan_masak_ibfk_2` FOREIGN KEY (`id_resep`) REFERENCES `master_resep` (`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `daftar_belanja`
--
ALTER TABLE `daftar_belanja`
  ADD CONSTRAINT `daftar_belanja_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `daftar_belanja_ibfk_2` FOREIGN KEY (`id_bahan`) REFERENCES `master_bahan` (`id_bahan`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `master_bahan`
--
ALTER TABLE `master_bahan`
  ADD CONSTRAINT `master_bahan_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `master_kategori` (`id_kategori`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `stok_user`
--
ALTER TABLE `stok_user`
  ADD CONSTRAINT `stok_user_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `weekly_grocery`
--
ALTER TABLE `weekly_grocery`
  ADD CONSTRAINT `weekly_grocery_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
