-- SQL script for PT MANU Payroll System
CREATE DATABASE IF NOT EXISTS gajiptmanu CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE gajiptmanu;

DROP TABLE IF EXISTS `penggajian`;
DROP TABLE IF EXISTS `karyawan`;
DROP TABLE IF EXISTS `gaji_pokok`;
DROP TABLE IF EXISTS `user`;

CREATE TABLE `user` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama` VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

INSERT INTO `user` (`username`, `password`, `nama`) VALUES
('admin', 'admin123', 'Manager HRD');

CREATE TABLE `gaji_pokok` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `pendidikan` VARCHAR(20) NOT NULL UNIQUE,
  `nilai` INT UNSIGNED NOT NULL
) ENGINE=InnoDB;

INSERT INTO `gaji_pokok` (`pendidikan`, `nilai`) VALUES
('SLTP', 2500000),
('SLTA', 2700000),
('S1', 4000000);

CREATE TABLE `karyawan` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `nik` VARCHAR(20) NOT NULL UNIQUE,
  `nama` VARCHAR(100) NOT NULL,
  `pendidikan` VARCHAR(20) NOT NULL,
  `jk` ENUM('LK','PR') NOT NULL,
  `jabatan` VARCHAR(100) DEFAULT '',
  `status_keluarga` VARCHAR(50) DEFAULT '',
  `alamat` VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB;

INSERT INTO `karyawan` (`nik`, `nama`, `pendidikan`, `jk`, `jabatan`, `status_keluarga`, `alamat`) VALUES
('20011', 'Q. Syifa', 'S1', 'PR', 'Staff HR', 'Belum Menikah', 'Padang'),
('20012', 'Gophar', 'SLTA', 'LK', 'Administrasi', 'Menikah', 'Padang'),
('20013', 'Rina Yusuf', 'S1', 'PR', 'Staff Operasional', 'Belum Menikah', 'Padang'),
('20014', 'Ahmad Kamal', 'SLTP', 'LK', 'Teknisi', 'Menikah', 'Padang'),
('20015', 'Dewi Rahma', 'SLTA', 'PR', 'Staff Keuangan', 'Menikah', 'Padang'),
('20016', 'Iwan Setiawan', 'SLTA', 'LK', 'Driver', 'Menikah', 'Padang'),
('20017', 'Siti Aminah', 'S1', 'PR', 'Staff Admin', 'Belum Menikah', 'Padang'),
('20018', 'Fajar Nugraha', 'SLTP', 'LK', 'Magang', 'Belum Menikah', 'Padang'),
('20019', 'Maya Putri', 'S1', 'PR', 'Staff Produksi', 'Menikah', 'Padang'),
('20020', 'Rudi Pratama', 'SLTA', 'LK', 'Support', 'Menikah', 'Padang');

CREATE TABLE `penggajian` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `karyawan_id` INT UNSIGNED NOT NULL,
  `periode` VARCHAR(20) NOT NULL,
  `tanggal` DATE NOT NULL,
  `gaji_pokok` INT UNSIGNED NOT NULL,
  `tunjangan` INT UNSIGNED NOT NULL,
  `potongan` INT UNSIGNED NOT NULL DEFAULT 0,
  `gaji_bersih` INT UNSIGNED NOT NULL,
  FOREIGN KEY (`karyawan_id`) REFERENCES `karyawan`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO `penggajian` (`karyawan_id`, `periode`, `tanggal`, `gaji_pokok`, `tunjangan`, `potongan`, `gaji_bersih`) VALUES
(1, 'Mei-2026', '2026-05-25', 4000000, 400000, 0, 4400000),
(2, 'Mei-2026', '2026-05-25', 2700000, 540000, 0, 3240000),
(3, 'Juni-2026', '2026-06-25', 4000000, 400000, 0, 4400000),
(4, 'Juni-2026', '2026-06-25', 2500000, 500000, 0, 3000000),
(5, 'Juli-2026', '2026-07-25', 2700000, 270000, 0, 2970000),
(6, 'Juli-2026', '2026-07-25', 2700000, 540000, 0, 3240000),
(7, 'Agustus-2026', '2026-08-25', 4000000, 400000, 0, 4400000),
(8, 'Agustus-2026', '2026-08-25', 2500000, 500000, 0, 3000000),
(9, 'September-2026', '2026-09-25', 4000000, 400000, 0, 4400000),
(10, 'September-2026', '2026-09-25', 2700000, 540000, 0, 3240000),
(1, 'Oktober-2026', '2026-10-25', 4000000, 400000, 0, 4400000),
(2, 'Oktober-2026', '2026-10-25', 2700000, 540000, 0, 3240000);

CREATE VIEW `v_laporan_gaji` AS
SELECT
  p.id AS penggajian_id,
  k.nik,
  k.nama,
  k.pendidikan,
  k.jk,
  p.periode,
  p.tanggal,
  p.gaji_pokok,
  p.tunjangan,
  p.gaji_bersih
FROM `penggajian` p
JOIN `karyawan` k ON p.karyawan_id = k.id;
