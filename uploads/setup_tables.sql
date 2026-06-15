CREATE DATABASE IF NOT EXISTS `olahin2` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `olahin2`;

CREATE TABLE IF NOT EXISTS `users` (
  `id_user`      INT          AUTO_INCREMENT PRIMARY KEY,
  `username`     VARCHAR(50)  NOT NULL UNIQUE,
  `password`     VARCHAR(255) NOT NULL,
  `email`        VARCHAR(100) NOT NULL UNIQUE,
  `kategori_mhs` VARCHAR(50)  DEFAULT NULL,
  `foto_profil`  VARCHAR(255) DEFAULT 'default.png',
  `deskripsi`    TEXT         DEFAULT NULL,
  `hobi`         VARCHAR(255) DEFAULT NULL,
  `role`         ENUM('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kategori_bahan` (
  `id_kategori`   INT         AUTO_INCREMENT PRIMARY KEY,
  `nama_kategori` VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `master_bahan` (
  `id_bahan`       INT            AUTO_INCREMENT PRIMARY KEY,
  `id_kategori`    INT            DEFAULT NULL,
  `nama_bahan`     VARCHAR(100)   NOT NULL,
  `satuan_terkecil` VARCHAR(50)   NOT NULL DEFAULT 'Pcs',
  `harga_estimasi` DECIMAL(10,2)  NOT NULL DEFAULT 0.00,
  FOREIGN KEY (`id_kategori`) REFERENCES `kategori_bahan`(`id_kategori`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `stok_user` (
  `id_stok`           INT         AUTO_INCREMENT PRIMARY KEY,
  `id_user`           INT         NOT NULL,
  `id_bahan`          INT         DEFAULT NULL,
  `nama_bahan_custom` VARCHAR(100) DEFAULT NULL,
  `kategori_custom`   VARCHAR(50)  DEFAULT NULL,
  `kuantitas`         VARCHAR(50)  NOT NULL,
  `tanggal_kadaluarsa` DATE        NOT NULL,
  FOREIGN KEY (`id_user`)  REFERENCES `users`(`id_user`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_bahan`) REFERENCES `master_bahan`(`id_bahan`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `master_resep` (
  `id_resep`      INT          AUTO_INCREMENT PRIMARY KEY,
  `id_user`       INT          DEFAULT NULL,
  `judul_resep`   VARCHAR(150) NOT NULL,
  `instruksi_masak` TEXT       NOT NULL,
  `kesulitan`     VARCHAR(50)  DEFAULT 'Mudah',
  `porsi`         INT          DEFAULT 2,
  `waktu_memasak` INT          DEFAULT 30,
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `kebutuhan_bahan_resep` (
  `id_kebutuhan`    INT           AUTO_INCREMENT PRIMARY KEY,
  `id_resep`        INT           NOT NULL,
  `id_bahan`        INT           NOT NULL,
  `jumlah_kebutuhan` DECIMAL(8,2) NOT NULL,
  `satuan`          VARCHAR(50)   NOT NULL,
  FOREIGN KEY (`id_resep`) REFERENCES `master_resep`(`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_bahan`) REFERENCES `master_bahan`(`id_bahan`)  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `resep_bahan` (
  `id_resep_bahan`    INT           AUTO_INCREMENT PRIMARY KEY,
  `id_resep`          INT           NOT NULL,
  `id_bahan`          INT           DEFAULT NULL,
  `nama_bahan_custom` VARCHAR(100)  DEFAULT NULL,
  `jumlah`            VARCHAR(50)   NOT NULL,
  FOREIGN KEY (`id_resep`) REFERENCES `master_resep`(`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_bahan`) REFERENCES `master_bahan`(`id_bahan`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `catatan_masak` (
  `id_catatan`   INT       AUTO_INCREMENT PRIMARY KEY,
  `id_user`      INT       NOT NULL,
  `id_resep`     INT       NOT NULL,
  `teks_catatan` TEXT      DEFAULT NULL,
  `file_audio`   VARCHAR(255) DEFAULT NULL,
  `created_at`   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`id_user`)  REFERENCES `users`(`id_user`)       ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_resep`) REFERENCES `master_resep`(`id_resep`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `anggaran_user` (
  `id_anggaran`            INT         AUTO_INCREMENT PRIMARY KEY,
  `id_user`                INT         NOT NULL,
  `target_bulanan`         INT         NOT NULL DEFAULT 0,
  `total_pengeluaran_aktual` INT       NOT NULL DEFAULT 0,
  `minggu_ke`              INT         NOT NULL DEFAULT 1,
  `bulan_tahun`            VARCHAR(7)  NOT NULL,
  `kategori_terbanyak`     VARCHAR(100) DEFAULT NULL,
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `weekly_grocery` (
  `id_grocery`  INT          AUTO_INCREMENT PRIMARY KEY,
  `id_user`     INT          NOT NULL,
  `nama_barang` VARCHAR(100) NOT NULL,
  `kuantitas`   VARCHAR(50)  NOT NULL,
  `harga`       INT          NOT NULL DEFAULT 0,
  `kategori`    VARCHAR(50)  DEFAULT 'Lainnya',
  `hari`        VARCHAR(10)  NOT NULL,
  `minggu_ke`   INT          NOT NULL DEFAULT 1,
  `bulan_tahun` VARCHAR(7)   NOT NULL,
  FOREIGN KEY (`id_user`) REFERENCES `users`(`id_user`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `berita_trending` (
  `id_berita`   INT          AUTO_INCREMENT PRIMARY KEY,
  `judul`       VARCHAR(150) NOT NULL,
  `gambar_url`  VARCHAR(255) DEFAULT NULL,
  `link_tujuan` VARCHAR(255) NOT NULL DEFAULT '#',
  `views`       INT          NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`username`, `password`, `email`, `role`) VALUES
('johndoe',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'john@example.com',    'user'),
('admin_olahin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@olahin.com', 'admin')
ON DUPLICATE KEY UPDATE id_user = id_user;

INSERT INTO `kategori_bahan` (`nama_kategori`) VALUES
('Sayuran'), ('Bumbu Dapur'), ('Daging & Ikan'), ('Susu & Telur'), ('Bahan Pokok'), ('Minuman'), ('Buah-buahan'), ('Lainnya')
ON DUPLICATE KEY UPDATE id_kategori = id_kategori;

INSERT INTO `master_bahan` (`id_kategori`, `nama_bahan`, `satuan_terkecil`, `harga_estimasi`) VALUES
(1, 'Bawang Merah', 'Kg',     35000),
(1, 'Bawang Putih', 'Kg',     40000),
(1, 'Cabai Rawit',  'Kg',     70000),
(1, 'Tomat',        'Kg',     15000),
(2, 'Minyak Goreng','Liter',  20000),
(2, 'Garam',        'Bungkus', 3000),
(2, 'Gula Pasir',   'Kg',     17000),
(3, 'Ayam Potong',  'Kg',     40000),
(3, 'Ikan Lele',    'Kg',     25000),
(4, 'Telur Ayam',   'Kg',     28000),
(5, 'Beras',        'Kg',     14000),
(5, 'Mie Instan',   'Bungkus', 3500)
ON DUPLICATE KEY UPDATE id_bahan = id_bahan;

INSERT INTO `anggaran_user` (`id_user`, `target_bulanan`, `total_pengeluaran_aktual`, `minggu_ke`, `bulan_tahun`, `kategori_terbanyak`) VALUES
(1, 1200000, 150000, 1, DATE_FORMAT(NOW(), '%Y-%m'), 'Bumbu Dapur'),
(2, 5000000, 1000000, 1, DATE_FORMAT(NOW(), '%Y-%m'), 'Daging & Ikan')
ON DUPLICATE KEY UPDATE id_anggaran = id_anggaran;

INSERT INTO `berita_trending` (`judul`, `gambar_url`, `link_tujuan`, `views`) VALUES
('Fluktuatif, Harga Cabai Rawit Kini Turun ke 70rb',            'https://images.unsplash.com/photo-1588166524941-3bf61a9c41db?q=80&w=600&auto=format&fit=crop', '#', 240),
('Permintaan Melonjak, Bawang Merah Naik Harga!',               'https://images.unsplash.com/photo-1618512496248-a07fe8376624?q=80&w=600&auto=format&fit=crop', '#',  95),
('Harga Beras Naik Terus, Pakar Ekonomi Beri Komentar Ini',     'https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=600&auto=format&fit=crop', '#', 120)
ON DUPLICATE KEY UPDATE id_berita = id_berita;

