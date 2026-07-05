-- ============================================================
--  SI-PERPUS — Database Setup
--  Sistem Informasi Perpustakaan Dompu
--  Jalankan di phpMyAdmin atau MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS `db_si_perpus`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_si_perpus`;

-- ============================================================
-- Tabel: petugas
-- ============================================================
CREATE TABLE IF NOT EXISTS `petugas` (
  `id_petugas`   INT          NOT NULL AUTO_INCREMENT,
  `nama_petugas` VARCHAR(100) NOT NULL,
  `username`     VARCHAR(50)  NOT NULL UNIQUE,
  `password`     VARCHAR(255) NOT NULL,
  `level`        ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_petugas`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Tabel: anggota
-- ============================================================
CREATE TABLE IF NOT EXISTS `anggota` (
  `id_anggota`   INT          NOT NULL AUTO_INCREMENT,
  `kode_anggota` VARCHAR(10)  NOT NULL UNIQUE,
  `nama_anggota` VARCHAR(100) NOT NULL,
  `kategori`     ENUM('Pelajar','Non-Pelajar') NOT NULL,
  `alamat`       TEXT         NOT NULL,
  `no_telp`      VARCHAR(20)  DEFAULT NULL,
  `tgl_daftar`   DATE         NOT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_anggota`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Tabel: buku
-- ============================================================
CREATE TABLE IF NOT EXISTS `buku` (
  `id_buku`      INT          NOT NULL AUTO_INCREMENT,
  `kode_buku`    VARCHAR(20)  NOT NULL UNIQUE,
  `judul_buku`   VARCHAR(200) NOT NULL,
  `pengarang`    VARCHAR(100) NOT NULL,
  `penerbit`     VARCHAR(100) DEFAULT NULL,
  `tahun_terbit` VARCHAR(4)   DEFAULT NULL,
  `stok`         INT          NOT NULL DEFAULT 0,
  `deskripsi`    TEXT         DEFAULT NULL,
  `created_at`   TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_buku`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Tabel: peminjaman
-- ============================================================
CREATE TABLE IF NOT EXISTS `peminjaman` (
  `id_peminjaman`      INT  NOT NULL AUTO_INCREMENT,
  `id_anggota`         INT  NOT NULL,
  `id_buku`            INT  NOT NULL,
  `id_petugas`         INT  DEFAULT NULL,
  `tgl_pinjam`         DATE NOT NULL,
  `tgl_harus_kembali`  DATE NOT NULL,
  `tgl_kembali_aktual` DATE DEFAULT NULL,
  `status`             ENUM('dipinjam','dikembalikan') NOT NULL DEFAULT 'dipinjam',
  `denda`              INT  NOT NULL DEFAULT 0,
  `created_at`         TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_peminjaman`),
  KEY `fk_pinjam_anggota` (`id_anggota`),
  KEY `fk_pinjam_buku`    (`id_buku`),
  KEY `fk_pinjam_petugas` (`id_petugas`),
  CONSTRAINT `fk_pinjam_anggota` FOREIGN KEY (`id_anggota`) REFERENCES `anggota` (`id_anggota`) ON DELETE RESTRICT,
  CONSTRAINT `fk_pinjam_buku`    FOREIGN KEY (`id_buku`)    REFERENCES `buku`    (`id_buku`)    ON DELETE RESTRICT,
  CONSTRAINT `fk_pinjam_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `petugas` (`id_petugas`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- Data Awal: Akun Admin
-- Password: admin123  (bcrypt)
-- ============================================================
-- Jalankan setup.php untuk insert akun admin dengan hash yang benar,
-- ATAU gunakan query berikut (password = admin123):
-- Hash di-generate dengan: password_hash('admin123', PASSWORD_DEFAULT)
-- Akses http://localhost/SI-Perpus/setup.php untuk install otomatis

-- ============================================================
-- Data Contoh: Buku
-- ============================================================
INSERT INTO `buku` (`kode_buku`, `judul_buku`, `pengarang`, `penerbit`, `tahun_terbit`, `stok`) VALUES
('BK-001', 'Laskar Pelangi',              'Andrea Hirata',      'Bentang Pustaka', '2005', 5),
('BK-002', 'Bumi Manusia',                'Pramoedya Ananta Toer','Hasta Mitra',   '1980', 3),
('BK-003', 'Negeri 5 Menara',             'A. Fuadi',           'Gramedia',        '2009', 4),
('BK-004', 'Sang Pemimpi',                'Andrea Hirata',      'Bentang Pustaka', '2006', 2),
('BK-005', 'Algoritma Pemrograman Dasar', 'Rinaldi Munir',      'Informatika',     '2016', 6);

-- ============================================================
-- Data Contoh: Anggota
-- ============================================================
INSERT INTO `anggota` (`kode_anggota`, `nama_anggota`, `kategori`, `alamat`, `no_telp`, `tgl_daftar`) VALUES
('ANG-001', 'Budi Santoso',    'Pelajar',     'Jl. Mawar No. 1, Dompu', '081234567890', CURDATE()),
('ANG-002', 'Siti Rahayu',     'Pelajar',     'Jl. Melati No. 5, Dompu','081298765432', CURDATE()),
('NON-001', 'Ahmad Fauzi',     'Non-Pelajar', 'Jl. Kenanga No. 10, Dompu','082111222333', CURDATE()),
('NON-002', 'Dewi Lestari',    'Non-Pelajar', 'Jl. Dahlia No. 3, Dompu', '082444555666', CURDATE());
